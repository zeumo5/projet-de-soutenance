<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Produit;
use App\Models\Vente;
use App\Models\Facture;
use App\Models\Ecriture;
use App\Models\Entreprise;
use App\Models\MouvementStock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Controleur des ventes.
 * La methode pos() affiche le point de vente (interface de caisse) et
 * la methode store() implemente le processus "Realiser une vente" du MCT :
 * enregistrer la vente, editer la facture, mettre a jour le stock,
 * puis generer l'ecriture comptable (regles RG6 a RG11).
 */
class VenteController extends Controller
{
    /**
     * Affiche l'interface du point de vente (caisse).
     * Fournit a la vue la liste des produits disponibles de l'entreprise
     * courante ainsi que ses parametres (devise, taux de taxe) pour le calcul
     * du total et l'affichage. La saisie de la vente est ensuite envoyee a store().
     */
    public function pos(Request $request)
    {
        $entId = $request->user()->ent_id;
        $entreprise = Entreprise::findOrFail($entId);

        // On ne propose a la vente que les produits encore en stock.
        $produits = Produit::deLEntreprise($entId)
                    ->where('pro_quantite', '>', 0)
                    ->orderBy('pro_designation')
                    ->get();
                    $clients = Client::deLEntreprise($entId)
            ->orderBy('cli_nom')
            ->get();
        return view('ventes.pos', compact(
    'entreprise',
    'produits',
    'clients'
));
    }

    public function store(Request $request)
    {
        // 1. Validation des donnees recues
        $donnees = $request->validate([
            'cli_id'              => 'nullable|integer',
            'lignes'              => 'required|array|min:1',
            'lignes.*.pro_id'     => 'required|integer',
            'lignes.*.quantite'   => 'required|integer|min:1',
            'mode_paiement'       => 'required|string',
            'lignes.*.remise' => 'nullable|numeric|min:0',
        ]);

        $entId = $request->user()->ent_id;
        $utiId = $request->user()->uti_id;

        // Toute l'operation est encapsulee dans une transaction :
        // soit tout reussit, soit rien n'est enregistre.
        $facture = DB::transaction(function () use ($donnees, $entId, $utiId) {

            // 2. ENREGISTRER LA VENTE : verifier le stock et calculer le total (RG7)
            $total = 0;
            $lignesPretes = [];
            foreach ($donnees['lignes'] as $ligne) {
                $produit = Produit::where('ent_id', $entId)->lockForUpdate()->findOrFail($ligne['pro_id']);

                if ($produit->pro_quantite < $ligne['quantite']) {
                    abort(422, "Stock insuffisant pour le produit : {$produit->pro_designation}");
                }
                $montantBrut = $produit->pro_prix_vente * $ligne['quantite'];

$remise = $ligne['remise'] ?? 0; // %

$montantRemise = $montantBrut * ($remise / 100);

$montant = $montantBrut - $montantRemise;

$montant = max(0, $montantBrut - $remise);
                $total  += $montant;
                $lignesPretes[] = [
    $produit,
    $ligne['quantite'],
    $produit->pro_prix_vente,
    $ligne['remise'] ?? 0
];
            }

            $vente = Vente::create([
                'ven_date'          => now(),
                'ven_montant_total' => $total,
                'uti_id'            => $utiId,
                'cli_id'            => $donnees['cli_id'] ?? null,
                'ent_id'            => $entId,
            ]);

            // 3. EDITER LES LIGNES, METTRE A JOUR LE STOCK (RG8, RG4)
            foreach ($lignesPretes as [$produit, $quantite, $prix, $remise])  {
                $vente->produits()->attach($produit->pro_id, [
    'lv_quantite'      => $quantite,
    'lv_prix_unitaire' => $prix,
    'lv_remise'        => $remise,
]);

                $produit->decrement('pro_quantite', $quantite);

                MouvementStock::create([
                    'mvt_type'     => 'SORTIE',
                    'mvt_quantite' => $quantite,
                    'mvt_date'     => now(),
                    'mvt_motif'    => "Vente #{$vente->ven_id}",
                    'pro_id'       => $produit->pro_id,
                    'ent_id'       => $entId,
                ]);
            }

            // 4. GENERER LA FACTURE avec un numero unique (RG9)
            $facture = Facture::create([
    'fac_numero'          => $this->genererNumeroFacture($entId),
    'fac_date'            => now(),
    'fac_mode_reglement'  => $donnees['mode_paiement'],
    'fac_statut'          => 'IMPAYEE',
    'ven_id'              => $vente->ven_id,
    'ent_id'              => $entId,
    'fac_montant' => $total,

]);

            // 5. GENERER L'ECRITURE COMPTABLE dans le journal des ventes (RG11)
            $this->genererEcritureVente($facture, $total, $entId);

            return $facture;
        });

        return response()->json([
    'message'     => 'Vente enregistree avec succes',
    'facture'     => $facture->fac_numero,
    'facture_id'  => $facture->fac_id,
], 201);

    }

    /**
     * Genere un numero de facture selon le format parametre de l'entreprise.
     */
    private function genererNumeroFacture(int $entId): string
    {
        $compteur = Facture::where('ent_id', $entId)->count() + 1;
        return sprintf('FAC-%s-%04d', date('Y'), $compteur);
    }

    /**
     * Ecriture comptable OHADA simplifiee : debit Caisse, credit Ventes et TVA.
     */
    private function genererEcritureVente(Facture $facture, float $totalTTC, int $entId): void
    {
        $taux = optional($facture->entreprise)->par_taux_taxe ?? 19.25;
        $ht   = round($totalTTC / (1 + $taux / 100), 2);
        $tva  = round($totalTTC - $ht, 2);

        $ecriture = Ecriture::create([
            'ecr_date'    => now(),
            'ecr_libelle' => "Vente facture {$facture->fac_numero}",
            'jou_code'    => 'VT',
            'ent_id'      => $entId,
        ]);

        // Partie double : total au debit, ventes HT et TVA au credit
        $ecriture->lignes()->createMany([
            ['cpt_numero' => '571',  'ent_id' => $entId, 'debit' => $totalTTC, 'credit' => 0],
            ['cpt_numero' => '701',  'ent_id' => $entId, 'debit' => 0,        'credit' => $ht],
            ['cpt_numero' => '4431', 'ent_id' => $entId, 'debit' => 0,        'credit' => $tva],
        ]);
    }
}
