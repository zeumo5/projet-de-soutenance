<?php

namespace App\Http\Controllers;

use App\Models\Entreprise;
use Illuminate\Support\Facades\DB;

/**
 * Comptabilite generale (referentiel SYSCOHADA).
 *
 * Affiche les ecritures par journal et controle l'equilibre de la partie double
 * (total des debits egal au total des credits, regle RG11). Les ecritures de vente
 * sont generees automatiquement par le VenteController.
 */
class ComptabiliteController extends Controller
{
    public function index()
    {
        $entreprise = Entreprise::findOrFail(auth()->user()->ent_id);
        $entId = $entreprise->ent_id;

        // Nombre d'ecritures par journal (pour les cartes de synthese)
        $journaux = DB::table('journaux')
            ->leftJoin('ecritures', 'ecritures.jou_code', '=', 'journaux.jou_code')
            ->where('journaux.ent_id', $entId)
            ->select('journaux.jou_code', 'journaux.jou_libelle', DB::raw('COUNT(ecritures.ecr_id) as nb'))
            ->groupBy('journaux.jou_code', 'journaux.jou_libelle')
            ->get();

        // Ecritures du journal des ventes avec leurs lignes
        $ecritures = DB::table('ecritures')
            ->join('ligne_ecriture', 'ligne_ecriture.ecr_id', '=', 'ecritures.ecr_id')
            ->leftJoin('comptes', function ($j) {
                $j->on('comptes.cpt_numero', '=', 'ligne_ecriture.cpt_numero')
                  ->on('comptes.ent_id', '=', 'ligne_ecriture.ent_id');
            })
            ->where('ecritures.ent_id', $entId)
            ->where('ecritures.jou_code', 'VT')
            ->select('ecritures.ecr_id', 'ecritures.ecr_date', 'ecritures.ecr_libelle',
                     'ligne_ecriture.cpt_numero', 'comptes.cpt_libelle',
                     'ligne_ecriture.debit', 'ligne_ecriture.credit')
            ->orderBy('ecritures.ecr_date')->orderBy('ecritures.ecr_id')
            ->get();

        $totalDebit  = $ecritures->sum('debit');
        $totalCredit = $ecritures->sum('credit');

        return view('comptabilite.index', compact(
            'entreprise', 'journaux', 'ecritures', 'totalDebit', 'totalCredit'
        ));
    }

    /** Balance generale : pour chaque compte, mouvements et soldes (debit = credit). */
    public function balance()
    {
        $entreprise = Entreprise::findOrFail(auth()->user()->ent_id);
        $entId = $entreprise->ent_id;

        $comptes = DB::table('comptes as c')
            ->leftJoin('ligne_ecriture as l', function ($j) {
                $j->on('l.cpt_numero', '=', 'c.cpt_numero')->on('l.ent_id', '=', 'c.ent_id');
            })
            ->where('c.ent_id', $entId)
            ->select('c.cpt_numero', 'c.cpt_libelle',
                     DB::raw('COALESCE(SUM(l.debit), 0) as mvt_debit'),
                     DB::raw('COALESCE(SUM(l.credit), 0) as mvt_credit'))
            ->groupBy('c.cpt_numero', 'c.cpt_libelle')
            ->orderBy('c.cpt_numero')
            ->get()
            ->map(function ($c) {
                $solde = $c->mvt_debit - $c->mvt_credit;
                $c->solde_debiteur  = $solde > 0 ? $solde : 0;
                $c->solde_crediteur = $solde < 0 ? -$solde : 0;
                return $c;
            });

        $totaux = [
            'debit'      => $comptes->sum('mvt_debit'),
            'credit'     => $comptes->sum('mvt_credit'),
            'sd'         => $comptes->sum('solde_debiteur'),
            'sc'         => $comptes->sum('solde_crediteur'),
        ];

        return view('comptabilite.balance', compact('entreprise', 'comptes', 'totaux'));
    }

    /** Grand livre d'un compte : mouvements detailles et solde progressif. */
    public function grandLivre()
    {
        $entreprise = Entreprise::findOrFail(auth()->user()->ent_id);
        $entId = $entreprise->ent_id;
        $cpt = request('compte', '411');

        $comptes = DB::table('comptes')->where('ent_id', $entId)->orderBy('cpt_numero')->get();
        $intitule = optional($comptes->firstWhere('cpt_numero', $cpt))->cpt_libelle;

        $lignes = DB::table('ligne_ecriture as l')
            ->join('ecritures as e', 'e.ecr_id', '=', 'l.ecr_id')
            ->where('l.ent_id', $entId)->where('l.cpt_numero', $cpt)
            ->select('e.ecr_date', 'e.jou_code', 'e.ecr_libelle', 'l.debit', 'l.credit')
            ->orderBy('e.ecr_date')->orderBy('e.ecr_id')
            ->get();

        // Solde progressif
        $solde = 0;
        foreach ($lignes as $l) {
            $solde += $l->debit - $l->credit;
            $l->solde = $solde;
        }

        return view('comptabilite.grand_livre', compact(
            'entreprise', 'comptes', 'cpt', 'intitule', 'lignes', 'solde'
        ));
    }

    /**
     * Etats financiers : bilan simplifie SYSCOHADA construit a partir des soldes.
     * Les comptes sont classes par leur premier chiffre (classe SYSCOHADA). Le
     * resultat (produits classe 7 moins charges classe 6) rejoint les capitaux
     * propres au passif. Par construction de la partie double, Actif = Passif.
     */
    public function etatsFinanciers()
    {
        $entreprise = Entreprise::findOrFail(auth()->user()->ent_id);
        $entId = $entreprise->ent_id;

        $soldes = DB::table('comptes as c')
            ->leftJoin('ligne_ecriture as l', function ($j) {
                $j->on('l.cpt_numero', '=', 'c.cpt_numero')->on('l.ent_id', '=', 'c.ent_id');
            })
            ->where('c.ent_id', $entId)
            ->select('c.cpt_numero', 'c.cpt_libelle',
                     DB::raw('COALESCE(SUM(l.debit) - SUM(l.credit), 0) as solde'))
            ->groupBy('c.cpt_numero', 'c.cpt_libelle')->get();

        $immob = []; $circulant = []; $tresoActif = []; $capitaux = []; $dettes = [];
        $charges = 0; $produits = 0;

        foreach ($soldes as $c) {
            $classe = substr($c->cpt_numero, 0, 1);
            $solde  = (float) $c->solde;
            $ligne  = ['numero' => $c->cpt_numero, 'libelle' => $c->cpt_libelle, 'montant' => abs($solde)];

            if ($classe === '2') {
                $immob[] = $ligne;
            } elseif ($classe === '3') {
                $circulant[] = $ligne;
            } elseif ($classe === '4') {
                $solde >= 0 ? $circulant[] = $ligne : $dettes[] = $ligne;
            } elseif ($classe === '5') {
                $solde >= 0 ? $tresoActif[] = $ligne : $dettes[] = $ligne;
            } elseif ($classe === '1') {
                $capitaux[] = $ligne;
            } elseif ($classe === '6') {
                $charges += $solde;
            } elseif ($classe === '7') {
                $produits += -$solde;
            }
        }

        $resultat = $produits - $charges;
        $capitaux[] = ['numero' => '12', 'libelle' => 'Resultat net de l\'exercice', 'montant' => $resultat];

        $actif = [
            ['titre' => 'Actif immobilise', 'lignes' => $immob],
            ['titre' => 'Actif circulant', 'lignes' => $circulant],
            ['titre' => 'Tresorerie - Actif', 'lignes' => $tresoActif],
        ];
        $passif = [
            ['titre' => 'Capitaux propres', 'lignes' => $capitaux],
            ['titre' => 'Dettes', 'lignes' => $dettes],
        ];

        $totalActif  = array_sum(array_merge(
            array_column($immob, 'montant'), array_column($circulant, 'montant'), array_column($tresoActif, 'montant')
        ));
        $totalPassif = array_sum(array_merge(
            array_column($capitaux, 'montant'), array_column($dettes, 'montant')
        ));

        return view('comptabilite.bilan', compact(
            'entreprise', 'actif', 'passif', 'totalActif', 'totalPassif', 'resultat'
        ));
    }
}
