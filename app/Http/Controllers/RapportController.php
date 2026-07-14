<?php

namespace App\Http\Controllers;

use App\Models\Entreprise;
use App\Models\Vente;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Rapports financiers et indicateurs (KPI) d'aide a la decision.
 *
 * Construit un compte de resultat simplifie, l'evolution du chiffre d'affaires et
 * de la marge, le classement des meilleurs clients et l'etat des creances. Ces
 * elements aident le dirigeant a piloter son entreprise.
 */
class RapportController extends Controller
{
    public function index()
    {
        $entreprise = Entreprise::findOrFail(auth()->user()->ent_id);
        $entId = $entreprise->ent_id;
        $annee = (int) request('annee', Carbon::now()->year);

        // Chiffre d'affaires de l'exercice
        $ca = (float) Vente::where('ent_id', $entId)->whereYear('ven_date', $annee)->sum('ven_montant_total');

        // Cout d'achat des marchandises vendues (compte 601)
        $coutAchat = (float) DB::table('ligne_vente')
            ->join('ventes', 'ventes.ven_id', '=', 'ligne_vente.ven_id')
            ->join('produits', 'produits.pro_id', '=', 'ligne_vente.pro_id')
            ->where('ventes.ent_id', $entId)->whereYear('ventes.ven_date', $annee)
            ->sum(DB::raw('ligne_vente.lv_quantite * produits.pro_prix_achat'));

        $compteResultat = [
            'ventes'        => $ca,
            'cout_achat'    => $coutAchat,
            'marge'         => $ca - $coutAchat,
        ];

        // Meilleurs clients par chiffre d'affaires (client rattache a la vente)
        $topClients = DB::table('ventes')
            ->join('clients', 'clients.cli_id', '=', 'ventes.cli_id')
            ->where('ventes.ent_id', $entId)->whereYear('ventes.ven_date', $annee)
            ->select('clients.cli_nom', DB::raw('SUM(ventes.ven_montant_total) as ca'))
            ->groupBy('clients.cli_id', 'clients.cli_nom')
            ->orderByDesc('ca')->limit(5)->get();

        // Etat des creances par anciennete (factures impayees, compte 411)
        $creances = DB::table('factures')->where('ent_id', $entId)->where('fac_statut', 'IMPAYEE')->sum('fac_montant');

        return view('rapports.index', compact('entreprise', 'compteResultat', 'topClients', 'creances', 'annee'));
    }
}
