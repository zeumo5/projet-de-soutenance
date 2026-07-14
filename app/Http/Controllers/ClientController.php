<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Entreprise;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Clients et fournisseurs.
 *
 * Liste les clients de l'entreprise active avec leur chiffre d'affaires cumule et
 * leur solde restant du (creances), utiles au suivi commercial et au recouvrement.
 */
class ClientController extends Controller
{
    public function index()
    {
        $entreprise = Entreprise::findOrFail(auth()->user()->ent_id);
        $entId = $entreprise->ent_id;

        // Le client est rattache a la vente (ventes.cli_id) ; la facture l'est a la vente.
        // CA = somme des ventes du client ; solde du = factures impayees liees a ses ventes.
        $clients = DB::table('clients as c')
            ->where('c.ent_id', $entId)
            ->select('c.cli_id', 'c.cli_nom', 'c.cli_niu', 'c.cli_telephone')
            ->selectSub(
                fn ($q) => $q->from('ventes')->whereColumn('ventes.cli_id', 'c.cli_id')
                             ->selectRaw('COALESCE(SUM(ven_montant_total), 0)'),
                'ca_total'
            )
            ->selectSub(
                fn ($q) => $q->from('factures')
                             ->join('ventes', 'ventes.ven_id', '=', 'factures.ven_id')
                             ->whereColumn('ventes.cli_id', 'c.cli_id')
                             ->where('factures.fac_statut', 'IMPAYEE')
                             ->selectRaw('COALESCE(SUM(factures.fac_montant), 0)'),
                'solde_du'
            )
            ->orderByDesc('ca_total')
            ->paginate(15);

        return view('clients.index', compact('entreprise', 'clients'));
    }

    public function create(Request $request)
    {
        $entreprise = Entreprise::findOrFail($request->user()->ent_id);
        $client = new Client();
        return view('clients.create', compact('entreprise', 'client'));
    }

    public function createModal(Request $request)
{
    $client = new Client();

    return view('clients.modal', compact('client'));
}

    public function store(Request $request)
    {
        $donnees = $this->valider($request);
$donnees['ent_id'] = $request->user()->ent_id;

$client = Client::create($donnees);

// Si la requête vient de la modale (AJAX)
if ($request->ajax() || $request->expectsJson()) {

    return response()->json([
        'success' => true,
        'message' => 'Client ajouté avec succès.',
        'client' => [
            'cli_id' => $client->cli_id,
            'cli_nom' => $client->cli_nom,
        ]
    ]);
}

// Fonctionnement normal du module Clients
return redirect()
    ->route('clients.index')
    ->with('ok', 'Client ajouté avec succès.');
    }

    public function edit(Request $request, $id)
    {
        $entreprise = Entreprise::findOrFail($request->user()->ent_id);
        $client = Client::deLEntreprise($entreprise->ent_id)->findOrFail($id);
        return view('clients.edit', compact('entreprise', 'client'));
    }

    public function update(Request $request, $id)
    {
        $client = Client::deLEntreprise($request->user()->ent_id)->findOrFail($id);
        $client->update($this->valider($request));

        return redirect()->route('clients.index')->with('ok', 'Client mis a jour.');
    }

    private function valider(Request $request): array
    {
        return $request->validate([
            'cli_nom'       => 'required|string|max:120',
            'cli_niu'       => 'nullable|string|max:30',
            'cli_adresse'   => 'nullable|string|max:200',
            'cli_telephone' => 'nullable|string|max:30',
            'cli_email'     => 'nullable|email|max:150',
        ]);
    }
}
