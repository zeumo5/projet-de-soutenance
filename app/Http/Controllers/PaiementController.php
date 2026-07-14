<?php

namespace App\Http\Controllers;

use App\Models\Entreprise;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Encaissements (paiements de factures).
 *
 * Enregistre un reglement client, met a jour le statut de la facture et genere
 * l'ecriture comptable correspondante au referentiel SYSCOHADA :
 *   - debit d'un compte de tresorerie (571 Caisse pour les especes, 521 Banque sinon) ;
 *   - credit du compte 411 Clients.
 * Le mouvement est encapsule dans une transaction pour garantir la coherence.
 */
class PaiementController extends Controller
{
    /** Ecran des encaissements : factures a encaisser, formulaire et derniers paiements. */
    public function index()
    {
        $entreprise = Entreprise::findOrFail(auth()->user()->ent_id);
        $entId = $entreprise->ent_id;

        $aEncaisser = DB::table('factures as f')
            ->join('ventes as v', 'v.ven_id', '=', 'f.ven_id')
            ->leftJoin('clients as c', 'c.cli_id', '=', 'v.cli_id')
            ->where('f.ent_id', $entId)->whereIn('f.fac_statut', ['IMPAYEE', 'PARTIELLE'])
            ->select('f.fac_id', 'f.fac_numero', 'f.fac_montant', 'f.fac_echeance',
                     DB::raw("COALESCE(c.cli_nom, 'Client de passage') as client"))
            ->orderBy('f.fac_echeance')->get();

        $derniers = DB::table('paiements as p')
            ->join('factures as f', 'f.fac_id', '=', 'p.fac_id')
            ->join('ventes as v', 'v.ven_id', '=', 'f.ven_id')
            ->leftJoin('clients as c', 'c.cli_id', '=', 'v.cli_id')
            ->where('p.ent_id', $entId)
            ->select('p.pay_date', 'p.pay_montant', 'p.pay_mode', 'f.fac_numero',
                     DB::raw("COALESCE(c.cli_nom, 'Client de passage') as client"))
            ->orderByDesc('p.pay_date')->limit(10)->get();

        $kpi = [
            'reste'        => (float) DB::table('factures')->where('ent_id', $entId)->whereIn('fac_statut', ['IMPAYEE', 'PARTIELLE'])->sum('fac_montant'),
            'encaisse'     => (float) DB::table('paiements')->where('ent_id', $entId)->sum('pay_montant'),
            'en_retard'    => DB::table('factures')->where('ent_id', $entId)->where('fac_statut', 'IMPAYEE')->where('fac_echeance', '<', now())->count(),
        ];

        return view('encaissements.index', compact('entreprise', 'aEncaisser', 'derniers', 'kpi'));
    }

    /** Enregistre un encaissement et genere l'ecriture comptable. */
    public function store(Request $request)
    {
        $entreprise = Entreprise::findOrFail($request->user()->ent_id);
        $entId = $entreprise->ent_id;

        $donnees = $request->validate([
            'fac_id'      => 'required|integer',
            'pay_montant' => 'required|numeric|min:1',
            'pay_mode'    => 'required|in:ESPECES,MOBILE_MONEY,VIREMENT,CARTE',
            'pay_date'    => 'required|date',
        ]);

        $facture = DB::table('factures')->where('ent_id', $entId)->where('fac_id', $donnees['fac_id'])->first();
        abort_if(! $facture, 404);

        DB::transaction(function () use ($donnees, $facture, $entId) {
            // 1. Enregistrer le paiement
            DB::table('paiements')->insert([
                'pay_montant' => $donnees['pay_montant'], 'pay_date' => $donnees['pay_date'],
                'pay_mode' => $donnees['pay_mode'], 'fac_id' => $facture->fac_id, 'ent_id' => $entId,
            ]);

            // 2. Mettre a jour le statut de la facture selon le cumul encaisse
            $cumul = (float) DB::table('paiements')->where('fac_id', $facture->fac_id)->sum('pay_montant');
            $statut = $cumul >= (float) $facture->fac_montant ? 'PAYEE' : 'PARTIELLE';
            DB::table('factures')->where('fac_id', $facture->fac_id)->update(['fac_statut' => $statut]);

            // 3. Generer l'ecriture : debit tresorerie (571 especes / 521 banque), credit 411 clients
            $compteTresorerie = $donnees['pay_mode'] === 'ESPECES' ? '571' : '521';
            $journal          = $donnees['pay_mode'] === 'ESPECES' ? 'CA' : 'BQ';

            $ecrId = DB::table('ecritures')->insertGetId([
                'ecr_date' => $donnees['pay_date'],
                'ecr_libelle' => 'Encaissement facture ' . $facture->fac_numero,
                'jou_code' => $journal, 'ent_id' => $entId,
            ]);
            DB::table('ligne_ecriture')->insert([
                ['ecr_id' => $ecrId, 'cpt_numero' => $compteTresorerie, 'ent_id' => $entId, 'debit' => $donnees['pay_montant'], 'credit' => 0],
                ['ecr_id' => $ecrId, 'cpt_numero' => '411', 'ent_id' => $entId, 'debit' => 0, 'credit' => $donnees['pay_montant']],
            ]);
        });

        return redirect()->route('encaissements.index')->with('ok', 'Encaissement enregistre et comptabilise.');
    }
}
