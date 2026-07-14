<style>
.head{display:flex;justify-content:space-between;align-items:flex-start;border:1px solid var(--line);border-radius:12px;padding:18px 20px}
.head .left{display:flex;gap:14px}
.head img{width:64px;height:64px;object-fit:contain;border-radius:10px;border:1px solid var(--line);padding:5px}
.doc-title{text-align:right}
.doc-title .t{font-size:30px;font-weight:800;color:var(--navy);letter-spacing:1px}
.doc-box{margin-top:10px;border:1px solid var(--line);border-radius:9px;font-size:12px;overflow:hidden;min-width:210px}
.doc-box div{display:flex;justify-content:space-between;padding:6px 11px}
.doc-box div:nth-child(odd){background:var(--soft)}
.doc-box b{color:var(--navy)}
</style>
<div class="sheet">

  <div class="head">
    <div class="left">
      <img src="{{ $entreprise->logoUrl() }}" alt="logo">
      <div>
        <div class="co-name">{{ strtoupper($entreprise->ent_raison_sociale) }}</div>
        <div class="co-meta">
          {{ $entreprise->ent_slogan }}<br>
          <b>RCCM</b> : {{ $entreprise->ent_rccm }} &nbsp; <b>NIU</b> : {{ $entreprise->ent_niu }}<br>
          {{ $entreprise->adresseComplete() }}<br>
          <b>Tel</b> : {{ $entreprise->ent_telephone }} &nbsp; <b>Email</b> : {{ $entreprise->ent_email }}
        </div>
      </div>
    </div>
    <div class="doc-title">
      <div class="t">FACTURE</div>
      <div class="doc-box">
        <div><span class="muted">Numero</span><b>{{ $facture->fac_numero }}</b></div>
        <div><span class="muted">Date</span><b>{{ $facture->fac_date->format('d/m/Y') }}</b></div>
        <div><span class="muted">Echeance</span><b>{{ optional($facture->fac_echeance)->format('d/m/Y') }}</b></div>
        <div><span class="muted">Reglement</span><b>{{ $facture->fac_mode_reglement }}</b></div>
      </div>
    </div>
  </div>

  <div class="party-grid">
    <div class="party">
      <div class="lab">Doit (client)</div>
      <div class="nm">{{ $facture->client->cli_nom }}</div>
      <div class="ln">NIU : {{ $facture->client->cli_niu ?: 'non communique' }}<br>{{ $facture->client->cli_adresse }}<br>Tel : {{ $facture->client->cli_telephone }}</div>
    </div>
    <div class="party">
      <div class="lab">Conditions</div>
      <div class="ln">Mode de reglement : {{ $facture->fac_mode_reglement }}<br>Echeance : {{ optional($facture->fac_echeance)->format('d/m/Y') }}<br>Vendeur : {{ $facture->vente->utilisateur->uti_nom ?? '' }}</div>
    </div>
  </div>

  <table class="lines">
    <thead><tr><th>Designation</th><th>Qte</th><th>P.U. HT</th><th>Remise</th><th>Montant HT</th></tr></thead>
    <tbody>
    @foreach($facture->lignes as $l)

    @php
    $montantLigne = $l->lv_quantite * $l->lv_prix_unitaire;
    $montantRemise = $montantLigne * (($l->lv_remise ?? 0) / 100);
    $montantFinal = $montantLigne - $montantRemise;
@endphp

      <tr>
        <td><div class="li-name">{{ $l->produit->pro_designation }}</div><div class="li-ref">Ref. {{ $l->produit->pro_code_barre }}</div></td>
        <td class="mono">{{ $l->lv_quantite }}</td>
        <td class="mono">{{ number_format($l->lv_prix_unitaire, 2, ',', ' ') }}</td>
        <td class="mono">{{ (int)($l->lv_remise ?? 0) }}%</td>
        <td class="mono">
    {{ number_format($montantFinal, 2, ',', ' ') }}
</td>
      </tr>
    @endforeach
    </tbody>
  </table>

  <div class="totals">
    <div class="row"><span class="muted">Total HT</span><span class="mono">{{ number_format($facture->total_ht, 2, ',', ' ') }}</span></div>
    @if($facture->total_remise > 0)
    <div class="row"><span class="muted">Remise commerciale</span><span class="mono">- {{ number_format($facture->total_remise, 2, ',', ' ') }}</span></div>
    @endif
    <div class="row"><span class="muted">TVA {{ rtrim(rtrim(number_format($entreprise->par_taux_taxe,2,',',''),'0'),',') }} %</span><span class="mono">{{ number_format($facture->total_tva, 2, ',', ' ') }}</span></div>
    <div class="row grand"><span>NET A PAYER</span><span class="mono">{{ number_format($facture->net_a_payer, 2, ',', ' ') }} {{ $entreprise->par_devise }}</span></div>
  </div>

  <div class="amount-words">
    Arretee la presente facture a la somme de : <b>{{ $facture->montant_lettres }}</b>.
  </div>

  <div class="sign"><div class="box"><div class="l">Signature et cachet du vendeur</div><div class="area"></div></div></div>

  <div class="legal">{{ $entreprise->par_pied_facture }}</div>

</div>
