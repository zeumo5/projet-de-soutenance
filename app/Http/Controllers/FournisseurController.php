<?php

namespace App\Http\Controllers;

use App\Models\Entreprise;
use App\Models\Fournisseur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Fournisseurs.
 *
 * Liste les fournisseurs de l'entreprise active avec le nombre de produits fournis
 * (association fournir du MCD). Le suivi des dettes s'appuiera sur le compte 401.
 */
class FournisseurController extends Controller
{
    public function index()
    {
        $entreprise = Entreprise::findOrFail(auth()->user()->ent_id);

        $fournisseurs = DB::table('fournisseurs as f')
            ->where('f.ent_id', $entreprise->ent_id)
            ->select('f.four_id', 'f.four_nom', 'f.four_telephone', 'f.four_email')
            ->selectSub(
                fn ($q) => $q->from('fournir')->whereColumn('fournir.four_id', 'f.four_id')
                             ->selectRaw('COUNT(*)'),
                'nb_produits'
            )
            ->orderBy('f.four_nom')
            ->paginate(20);

        return view('fournisseurs.index', compact('entreprise', 'fournisseurs'));
    }

    public function create(Request $request)
    {
        $entreprise = Entreprise::findOrFail($request->user()->ent_id);
        $fournisseur = new Fournisseur();
        return view('fournisseurs.create', compact('entreprise', 'fournisseur'));
    }

    public function store(Request $request)
    {
        $donnees = $this->valider($request);
        $donnees['ent_id'] = $request->user()->ent_id;
        Fournisseur::create($donnees);

        return redirect()->route('fournisseurs.index')->with('ok', 'Fournisseur ajoute avec succes.');
    }

    public function edit(Request $request, $id)
    {
        $entreprise = Entreprise::findOrFail($request->user()->ent_id);
        $fournisseur = Fournisseur::deLEntreprise($entreprise->ent_id)->findOrFail($id);
        return view('fournisseurs.edit', compact('entreprise', 'fournisseur'));
    }

    public function update(Request $request, $id)
    {
        $fournisseur = Fournisseur::deLEntreprise($request->user()->ent_id)->findOrFail($id);
        $fournisseur->update($this->valider($request));

        return redirect()->route('fournisseurs.index')->with('ok', 'Fournisseur mis a jour.');
    }

    private function valider(Request $request): array
    {
        return $request->validate([
            'four_nom'       => 'required|string|max:120',
            'four_telephone' => 'nullable|string|max:30',
            'four_email'     => 'nullable|email|max:150',
        ]);
    }
}
