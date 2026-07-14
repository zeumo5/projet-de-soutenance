<?php

namespace App\Http\Controllers;

use App\Models\Entreprise;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

/**
 * Edition des factures.
 *
 * Le document utilise toujours le modele choisi dans la configuration de
 * l'entreprise (classique, moderne, epure ou recu). Le meme code produit donc
 * une facture a l'image de chaque entreprise cliente.
 */
class FactureController extends Controller
{
    /** Liste des factures de l'entreprise avec le client (via la vente) et le suivi des encaissements. */
    public function index()
    {
        $entreprise = Entreprise::findOrFail(auth()->user()->ent_id);
        $entId = $entreprise->ent_id;

        $factures = DB::table('factures as f')
            ->join('ventes as v', 'v.ven_id', '=', 'f.ven_id')
            ->leftJoin('clients as c', 'c.cli_id', '=', 'v.cli_id')
            ->where('f.ent_id', $entId)
            ->select('f.fac_id', 'f.fac_numero', 'f.fac_date', 'f.fac_echeance',
                     'f.fac_montant', 'f.fac_statut',
                     DB::raw("COALESCE(c.cli_nom, 'Client de passage') as client"))
            ->orderByDesc('f.fac_date')->orderByDesc('f.fac_id')
            ->paginate(20);

        $kpi = [
            'total'    => (float) DB::table('factures')->where('ent_id', $entId)->sum('fac_montant'),
            'encaisse' => (float) DB::table('paiements')->where('ent_id', $entId)->sum('pay_montant'),
            'impaye'   => (float) DB::table('factures')->where('ent_id', $entId)->where('fac_statut', 'IMPAYEE')->sum('fac_montant'),
            'nb'       => DB::table('factures')->where('ent_id', $entId)->count(),
        ];

        return view('factures.index', compact('entreprise', 'factures', 'kpi'));
    }

    /** Affiche la facture a l'ecran (rendu HTML du modele configure). */
    public function show($id)
    {
        [$entreprise, $facture] = $this->charger($id);
        return view('factures.document', compact('entreprise', 'facture'));
    }

    /**
     * Apercu d'une facture avec des donnees de demonstration, dans le modele
     * actuellement configure. Permet de visualiser le rendu sans vente reelle.
     */
    public function apercu()
    {
        $entreprise = Entreprise::findOrFail(auth()->user()->ent_id);

        $ligne = fn($des, $code, $q, $pu) => (object) [
            'produit' => (object) ['pro_designation' => $des, 'pro_code_barre' => $code],
            'lv_quantite' => $q, 'lv_prix_unitaire' => $pu, 'lv_remise' => 0,
            'montant_ht' => $q * $pu,
        ];

        $facture = (object) [
            'fac_numero' => 'FAC-2026-0010',
            'fac_date' => now(), 'fac_echeance' => now()->addDays(30),
            'fac_mode_reglement' => 'Especes', 'fac_statut' => 'IMPAYEE',
            'client' => (object) [
                'cli_nom' => 'Etablissements LE BON PRIX', 'cli_niu' => 'P098765432109M',
                'cli_adresse' => 'Marche Mboppi, Douala', 'cli_telephone' => '(+237) 6 77 88 99 00',
            ],
            'vente' => (object) ['utilisateur' => (object) ['uti_nom' => auth()->user()->uti_nom ?? 'Edith J.']],
            'lignes' => collect([
                $ligne('Jus de fruit 1L', '6111000000024', 3, 503.14),
                $ligne('Eau minerale 1,5L', 'EA-014', 12, 251.57),
                $ligne('Riz parfume 5kg', 'RI-220', 4, 4192.46),
            ]),
        ];

        $taux = (float) $entreprise->par_taux_taxe / 100;
        $facture->total_ht = $facture->lignes->sum('montant_ht');
        $facture->total_remise = 0;
        $facture->total_tva = round($facture->total_ht * $taux, 2);
        $facture->net_a_payer = $facture->total_ht + $facture->total_tva;
        $facture->montant_lettres = $this->enLettres($facture->net_a_payer, $entreprise->par_devise);

        return view('factures.document', compact('entreprise', 'facture'));
    }

    /** Telecharge la facture au format PDF. */
    public function pdf($id)
    {
        [$entreprise, $facture] = $this->charger($id);

        $format = $entreprise->par_modele_facture === 'recu' ? [0, 0, 226.77, 650] : 'a4';
        $pdf = Pdf::loadView('factures.document', compact('entreprise', 'facture'))
            ->setPaper($format);

        return $pdf->download($facture->fac_numero . '.pdf');
    }

    /**
     * Charge la facture a partir de sa vente (client, lignes, vendeur) et calcule
     * les totaux a partir du taux de taxe de l'entreprise. Le montant net est
     * enregistre sur la facture (fac_montant) pour les besoins des rapports.
     */
    private function charger($id): array
    {
        $entreprise = Entreprise::findOrFail(auth()->user()->ent_id);
        $entId = $entreprise->ent_id;

        $facligne = DB::table('factures')->where('ent_id', $entId)->where('fac_id', $id)->first();
        abort_if(! $facligne, 404);

        $vente   = DB::table('ventes')->where('ven_id', $facligne->ven_id)->first();
        $client  = DB::table('clients')->where('cli_id', optional($vente)->cli_id)->first();
        $vendeur = DB::table('utilisateurs')->where('uti_id', optional($vente)->uti_id)->first();

        $lignes = DB::table('ligne_vente')
            ->join('produits', 'produits.pro_id', '=', 'ligne_vente.pro_id')
            ->where('ligne_vente.ven_id', $facligne->ven_id)
            ->select(
    'produits.pro_designation',
    'produits.pro_code_barre',
    'ligne_vente.lv_quantite',
    'ligne_vente.lv_prix_unitaire',
    'ligne_vente.lv_remise'
)
            ->get()
            ->map(function ($r) {

    $brut = $r->lv_quantite * $r->lv_prix_unitaire;

    $montantRemise = $brut * ($r->lv_remise / 100);

    return (object)[
        'produit' => (object)[
            'pro_designation' => $r->pro_designation,
            'pro_code_barre'  => $r->pro_code_barre,
        ],
        'lv_quantite'       => $r->lv_quantite,
        'lv_prix_unitaire'  => $r->lv_prix_unitaire,
        'lv_remise'         => $r->lv_remise,
        'montant_ht'        => $brut - $montantRemise,
    ];
});

        $taux    = (float) $entreprise->par_taux_taxe / 100;
        $totalHt = $lignes->sum('montant_ht');
$totalRemise = $lignes->sum(function ($l) {

    $brut = $l->lv_quantite * $l->lv_prix_unitaire;

    return $brut * ($l->lv_remise / 100);

});
        $facture = (object) [
            'fac_id' => $facligne->fac_id, 'fac_numero' => $facligne->fac_numero,
            'fac_date' => \Illuminate\Support\Carbon::parse($facligne->fac_date),
            'fac_echeance' => $facligne->fac_echeance ? \Illuminate\Support\Carbon::parse($facligne->fac_echeance) : null,
            'fac_mode_reglement' => $facligne->fac_mode_reglement ?: 'Especes',
            'fac_statut' => $facligne->fac_statut,
            'client' => (object) [
                'cli_nom' => $client->cli_nom ?? 'Client de passage',
                'cli_niu' => $client->cli_niu ?? null,
                'cli_adresse' => $client->cli_adresse ?? '',
                'cli_telephone' => $client->cli_telephone ?? '',
            ],
            'vente' => (object) ['utilisateur' => (object) ['uti_nom' => $vendeur->uti_nom ?? '']],
            'lignes' => $lignes,
            'total_ht' => $totalHt, 'total_remise' => $totalRemise,
            'total_tva' => round($totalHt * $taux, 2),
        ];
        $facture->net_a_payer = $totalHt + $facture->total_tva;
        $facture->montant_lettres = $this->enLettres($facture->net_a_payer, $entreprise->par_devise);

        return [$entreprise, $facture];
    }

    /** Convertit un montant en toutes lettres (francs CFA). */
    private function enLettres(float $montant, string $devise): string
    {
        $f = new \NumberFormatter('fr', \NumberFormatter::SPELLOUT);
        return $f->format((int) round($montant)) . ' francs ' . $devise;
    }
}
