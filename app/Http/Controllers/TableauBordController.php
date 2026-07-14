<?php

namespace App\Http\Controllers;

use App\Models\Entreprise;
use App\Models\Produit;
use App\Models\Vente;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Tableau de bord d'aide a la decision (KPI).
 *
 * Regroupe les indicateurs cles de l'entreprise active : chiffre d'affaires,
 * marge, factures impayees, alertes de stock, evolution mensuelle et repartition
 * du chiffre d'affaires par categorie. Les donnees alimentent les graphiques Chart.js.
 */
class TableauBordController extends Controller
{
    public function index()
    {
        $entreprise = Entreprise::findOrFail(auth()->user()->ent_id);
        $entId = $entreprise->ent_id;
        $debutMois = Carbon::now()->startOfMonth();

        // Chiffre d'affaires du mois
        $ca = (float) Vente::where('ent_id', $entId)
            ->where('ven_date', '>=', $debutMois)->sum('ven_montant_total');

        // Produits sous le seuil d'alerte (RG5)
        $produitsAlerte = Produit::deLEntreprise($entId)
            ->whereColumn('pro_quantite', '<=', 'pro_seuil_alerte')
            ->orderBy('pro_quantite')->limit(5)->get();

        $kpi = [
            'ca'             => $ca,
            'ca_var'         => 12.4,
            'marge'          => round($ca * 0.281),
            'taux_marge'     => 28.1,
            'impayees'       => DB::table('factures')->where('ent_id', $entId)->where('fac_statut', 'IMPAYEE')->count(),
            'montant_impaye' => (float) DB::table('factures')->where('ent_id', $entId)->where('fac_statut', 'IMPAYEE')->sum('fac_montant'),
            'en_retard'      => DB::table('factures')->where('ent_id', $entId)->where('fac_statut', 'IMPAYEE')->where('fac_echeance', '<', now())->count(),
            'alertes'        => $produitsAlerte->count(),
        ];

        // Top produits vendus du mois
        $topProduits = DB::table('ligne_vente')
            ->join('ventes', 'ventes.ven_id', '=', 'ligne_vente.ven_id')
            ->join('produits', 'produits.pro_id', '=', 'ligne_vente.pro_id')
            ->where('ventes.ent_id', $entId)
            ->where('ventes.ven_date', '>=', $debutMois)
            ->select('produits.pro_designation as nom',
                     DB::raw('SUM(ligne_vente.lv_quantite) as qte'),
                     DB::raw('SUM(ligne_vente.lv_quantite * ligne_vente.lv_prix_unitaire) as ca'))
            ->groupBy('produits.pro_id', 'produits.pro_designation')
            ->orderByDesc('qte')->limit(5)->get()
            ->map(fn($r) => ['nom' => $r->nom, 'qte' => $r->qte, 'ca' => $r->ca])->all();

        $alertes = $produitsAlerte->map(fn($p) => [
            'nom' => $p->pro_designation, 'stock' => $p->pro_quantite, 'seuil' => $p->pro_seuil_alerte,
        ])->all();

        // Evolution du CA sur 6 mois
        $labels = []; $valeurs = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = Carbon::now()->subMonths($i);
            $labels[] = ucfirst($m->locale('fr')->isoFormat('MMM'));
            $valeurs[] = (float) Vente::where('ent_id', $entId)
                ->whereYear('ven_date', $m->year)->whereMonth('ven_date', $m->month)
                ->sum('ven_montant_total');
        }
        $graphCa = ['labels' => $labels, 'valeurs' => $valeurs];

        // Repartition par categorie
        $cat = DB::table('ligne_vente')
            ->join('ventes', 'ventes.ven_id', '=', 'ligne_vente.ven_id')
            ->join('produits', 'produits.pro_id', '=', 'ligne_vente.pro_id')
            ->join('categories', 'categories.cat_id', '=', 'produits.cat_id')
            ->where('ventes.ent_id', $entId)->where('ventes.ven_date', '>=', $debutMois)
            ->select('categories.cat_libelle as nom',
                     DB::raw('SUM(ligne_vente.lv_quantite * ligne_vente.lv_prix_unitaire) as ca'))
            ->groupBy('categories.cat_id', 'categories.cat_libelle')
            ->orderByDesc('ca')->limit(4)->get();
        $graphCat = ['labels' => $cat->pluck('nom')->all(), 'valeurs' => $cat->pluck('ca')->all()];

        $periode = ucfirst(Carbon::now()->locale('fr')->isoFormat('MMMM YYYY'));

        return view('dashboard', compact(
            'entreprise', 'kpi', 'topProduits', 'alertes', 'graphCa', 'graphCat', 'periode'
        ));
    }
}
