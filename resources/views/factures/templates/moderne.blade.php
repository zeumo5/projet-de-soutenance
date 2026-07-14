<style>
.sheet{padding:0}
.band{background:var(--navy);color:#fff;padding:30px 16mm 26px;display:flex;justify-content:space-between;align-items:center;position:relative}
.band::after{content:"";position:absolute;left:0;right:0;bottom:0;height:5px;background:linear-gradient(90deg,var(--gold),#d8b56a)}
.band .l{display:flex;gap:14px;align-items:center}
.band img{width:54px;height:54px;border-radius:11px;background:#fff;padding:5px;object-fit:contain}
.band .co{font-size:20px;font-weight:800}
.band .sl{font-size:11.5px;color:#aab4d8;margin-top:2px}
.band .r{text-align:right}
.band .r .t{font-size:26px;font-weight:800;letter-spacing:3px}
.band .r .n{font-size:12.5px;color:#cfd6ea;margin-top:4px}
.body{padding:24px 16mm 16mm}
.co-strip{display:flex;gap:24px;font-size:11px;color:var(--muted);margin-top:14px;flex-wrap:wrap}
.co-strip b{color:var(--ink)}
</style>
<div class="sheet">
  <div class="band">
    <div class="l">
      <img src="{{ $entreprise->logoUrl() }}" alt="logo">
      <div><div class="co">{{ $entreprise->ent_raison_sociale }}</div><div class="sl">{{ $entreprise->ent_slogan }}</div></div>
    </div>
    <div class="r"><div class="t">FACTURE</div><div class="n">No {{ $facture->fac_numero }} &bull; {{ $facture->fac_date->format('d/m/Y') }}</div></div>
  </div>

  <div class="body">
    <div class="party-grid" style="margin-top:4px">
      <div class="party">
        <div class="lab">Facture a</div>
        <div class="nm">{{ $facture->client->cli_nom }}</div>
        <div class="ln">NIU : {{ $facture->client->cli_niu ?: 'non communique' }}<br>{{ $facture->client->cli_adresse }}<br>Tel : {{ $facture->client->cli_telephone }}</div>
      </div>
      <div class="party">
        <div class="lab">Details</div>
        <div class="ln"><b style="color:var(--navy)">Echeance</b> : {{ optional($facture->fac_echeance)->format('d/m/Y') }}<br>
        <b style="color:var(--navy)">Reglement</b> : {{ $facture->fac_mode_reglement }}<br>
        <b style="color:var(--navy)">Statut</b> : <span class="tag {{ $facture->fac_statut === 'PAYEE' ? 'tag-paid' : 'tag-pay' }}">{{ ucfirst(strtolower($facture->fac_statut)) }}</span></div>
      </div>
    </div>

    <table class="lines">
      <thead><tr><th>Designation</th><th>Qte</th><th>P.U. HT</th><th>Montant HT</th></tr></thead>
      <tbody>
      @foreach($facture->lignes as $l)
        <tr>
          <td><div class="li-name">{{ $l->produit->pro_designation }}</div><div class="li-ref">Ref. {{ $l->produit->pro_code_barre }}</div></td>
          <td class="mono">{{ $l->lv_quantite }}</td>
          <td class="mono">{{ number_format($l->lv_prix_unitaire, 2, ',', ' ') }}</td>
          <td class="mono">{{ number_format($l->montant_ht, 2, ',', ' ') }}</td>
        </tr>
      @endforeach
      </tbody>
    </table>

    <div class="totals">
      <div class="row"><span class="muted">Total HT</span><span class="mono">{{ number_format($facture->total_ht, 2, ',', ' ') }}</span></div>
      <div class="row"><span class="muted">TVA {{ rtrim(rtrim(number_format($entreprise->par_taux_taxe,2,',',''),'0'),',') }} %</span><span class="mono">{{ number_format($facture->total_tva, 2, ',', ' ') }}</span></div>
      <div class="row grand gold"><span>NET A PAYER</span><span class="mono">{{ number_format($facture->net_a_payer, 2, ',', ' ') }} {{ $entreprise->par_devise }}</span></div>
    </div>

    <div class="amount-words">Arretee la presente facture a la somme de : <b>{{ $facture->montant_lettres }}</b>.</div>

    <div class="co-strip">
      <span><b>RCCM</b> {{ $entreprise->ent_rccm }}</span>
      <span><b>NIU</b> {{ $entreprise->ent_niu }}</span>
      <span><b>Adresse</b> {{ $entreprise->adresseComplete() }}</span>
      <span><b>Tel</b> {{ $entreprise->ent_telephone }}</span>
    </div>
    <div class="legal">{{ $entreprise->par_pied_facture }}</div>
  </div>
</div>
