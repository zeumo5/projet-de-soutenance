<?php

namespace App\Http\Controllers;

use App\Models\MouvementStock;
use App\Models\Produit;
use App\Models\Entreprise;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Controleur des produits : gestion classique (CRUD) et recherche par code-barres
 * pour la vente automatique (lecture par douchette ou camera).
 */
class ProduitController extends Controller
{
    // Liste des produits de l'entreprise courante avec les statistiques de stock
    public function index(Request $request)
    {
        $entId = $request->user()->ent_id;
        $entreprise = Entreprise::findOrFail($entId);

        $produits = Produit::deLEntreprise($entId)
                    ->with('categorie')
                    ->orderBy('pro_designation')
                    ->paginate(20);

        $stats = [
            'total'        => Produit::deLEntreprise($entId)->count(),
            'valeur_stock' => (float) Produit::deLEntreprise($entId)->sum(DB::raw('pro_quantite * pro_prix_achat')),
            'alertes'      => Produit::deLEntreprise($entId)->whereColumn('pro_quantite', '<=', 'pro_seuil_alerte')->where('pro_quantite', '>', 0)->count(),
            'ruptures'     => Produit::deLEntreprise($entId)->where('pro_quantite', 0)->count(),
        ];

        return view('produits.index', compact('entreprise', 'produits', 'stats'));
    }

    // Formulaire de creation d'un produit
    public function create(Request $request)
    {
        $entreprise = Entreprise::findOrFail($request->user()->ent_id);
        $categories = DB::table('categories')->where('ent_id', $entreprise->ent_id)->orderBy('cat_libelle')->get();
        $produit = new Produit();
        return view('produits.create', compact('entreprise', 'categories', 'produit'));
    }

    // Enregistrement d'un nouveau produit
    public function store(Request $request)
    {
        $donnees = $this->valider($request);
        $donnees['ent_id'] = $request->user()->ent_id;
        Produit::create($donnees);

        return redirect()->route('produits.index')->with('ok', 'Produit ajoute avec succes.');
    }

    // Formulaire d'edition
    public function edit(Request $request, $id)
    {
        $entreprise = Entreprise::findOrFail($request->user()->ent_id);
        $produit = Produit::deLEntreprise($entreprise->ent_id)->findOrFail($id);
        $categories = DB::table('categories')->where('ent_id', $entreprise->ent_id)->orderBy('cat_libelle')->get();
        return view('produits.edit', compact('entreprise', 'categories', 'produit'));
    }

    // Mise a jour d'un produit
    public function update(Request $request, $id)
    {
        $produit = Produit::deLEntreprise($request->user()->ent_id)->findOrFail($id);
        $produit->update($this->valider($request, $produit->pro_id));

        return redirect()->route('produits.index')->with('ok', 'Produit mis a jour.');
    }

    // Regles de validation communes (creation et edition)
    private function valider(Request $request, $id = null): array
    {
        return $request->validate([
            'pro_designation'  => 'required|string|max:150',
            'pro_code_barre'   => 'nullable|string|max:50',
            'cat_id'           => 'required|integer|exists:categories,cat_id',
            'pro_prix_achat'   => 'required|numeric|min:0',
            'pro_prix_vente'   => 'required|numeric|min:0',
            'pro_quantite'     => 'required|integer|min:0',
            'pro_seuil_alerte' => 'required|integer|min:0',
        ]);
    }

    // Recherche d'un produit par son code-barres (appelee par le scanner du point de vente)
    public function scanByBarcode(Request $request)
    {
        $request->validate(['code_barre' => 'required|string']);

        $produit = Produit::deLEntreprise($request->user()->ent_id)
                    ->where('pro_code_barre', $request->code_barre)
                    ->first();

        if (! $produit) {
            return response()->json(['trouve' => false, 'message' => 'Produit inconnu'], 404);
        }

        return response()->json([
            'trouve'     => true,
            'pro_id'     => $produit->pro_id,
            'designation'=> $produit->pro_designation,
            'prix_vente' => $produit->pro_prix_vente,
            'stock'      => $produit->pro_quantite,
            'alerte'     => $produit->estEnAlerte(),
        ]);
    }

    // affiche les details du produit
  public function show(Request $request, $id)
{
    $entreprise = Entreprise::findOrFail($request->user()->ent_id);

    $produit = Produit::deLEntreprise($entreprise->ent_id)
                ->with('categorie')
                ->findOrFail($id);

    $mouvements = MouvementStock::where('ent_id', $entreprise->ent_id)
                    ->where('pro_id', $produit->pro_id)
                    ->orderByDesc('mvt_date')
                    ->take(10)
                    ->get();

    return view('produits.show', compact(
        'entreprise',
        'produit',
        'mouvements'
    ));
}
}
