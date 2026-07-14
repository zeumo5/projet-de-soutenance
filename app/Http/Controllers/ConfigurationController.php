<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Entreprise;

/**
 * Configuration personnalisee de l'entreprise.
 *
 * Permet a chaque entreprise cliente de saisir son identite, ses coordonnees,
 * ses parametres fiscaux et de choisir le modele de facture applique. C'est le
 * point unique d'adaptation du logiciel a une nouvelle entreprise.
 */
class ConfigurationController extends Controller
{
    /** Affiche le formulaire de configuration de l'entreprise active. */
    public function edit()
    {
        $entreprise = Entreprise::findOrFail(auth()->user()->ent_id);
        return view('configuration.entreprise', compact('entreprise'));
    }

    /** Enregistre la configuration (et le logo le cas echeant). */
    public function update(Request $request)
    {
        $entreprise = Entreprise::findOrFail(auth()->user()->ent_id);

        $donnees = $request->validate([
            'ent_raison_sociale' => 'required|string|max:150',
            'ent_slogan'         => 'nullable|string|max:150',
            'ent_rccm'           => 'nullable|string|max:50',
            'ent_niu'            => 'nullable|string|max:30',
            'ent_adresse'        => 'nullable|string|max:200',
            'ent_ville'          => 'nullable|string|max:80',
            'ent_pays'           => 'nullable|string|max:80',
            'ent_telephone'      => 'nullable|string|max:30',
            'ent_email'          => 'nullable|email|max:150',
            'par_devise'         => 'required|string|max:10',
            'par_taux_taxe'      => 'required|numeric|min:0|max:100',
            'par_modele_facture' => 'required|in:classique,moderne,epure,recu',
            'par_pied_facture'   => 'nullable|string|max:400',
        ]);

        if ($request->hasFile('ent_logo')) {
            $donnees['ent_logo'] = $request->file('ent_logo')->store('logos', 'public');
        }

        $entreprise->update($donnees);

        return redirect()->route('configuration.entreprise')
            ->with('ok', 'La configuration a ete enregistree.');
    }
}
