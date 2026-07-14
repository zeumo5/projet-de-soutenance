<style>
.sheet{padding:24mm 20mm}
.top{display:flex;justify-content:space-between;align-items:flex-start}
.top .co{display:flex;gap:12px;align-items:center}
.top img{width:40px;height:40px;object-fit:contain}
.top .co .nm{font-size:16px;font-weight:700;color:var(--navy)}
.top .co .sl{font-size:11px;color:var(--muted)}
.top .doc{text-align:right}
.top .doc .t{font-size:13px;letter-spacing:4px;color:var(--muted);font-weight:600}
.top .doc .n{font-size:22px;font-weight:800;color:var(--navy);margin-top:2px}
.hr{height:1px;background:var(--line);margin:22px 0}
.meta{display:flex;justify-content:space-between;font-size:12px}
.meta .b .lab{font-size:10px;text-transform:uppercase;letter-spacing:1px;color:var(--muted);margin-bottom:5px}
.meta .b .v{color:var(--ink);line-height:1.7}.meta .b .v b{color:var(--navy)}
table.lines th{background:none;color:var(--muted);border-bottom:2px solid var(--navy);border-radius:0}
table.lines td{border-bottom:1px solid #eef1f6}
table.lines tbody tr:nth-child(even){background:none}
.totals .row{border-bottom:1px dotted var(--line)}
.totals .row.grand{background:none;color:var(--navy);border:none;border-top:2px solid var(--navy);border-radius:0;padding:13px 4px}
.foot-min{display:flex;justify-content:space-between;align-items:flex-end;margin-top:34px}
.foot-min .legal{border:none;padding:0;margin:0;max-width:60%}
</style>
<div class="sheet">
  <div class="top">
    <div class="co">
      <img src="{{ $entreprise->logoUrl() }}" alt="logo">
      <div><div class="nm">{{ $entreprise->ent_raison_sociale }}</div><div class="sl">{{ $entreprise->ent_slogan }}</div></div>
    </div>
    <div class="doc"><div class="t">FACTURE</div><div class="n">{{ $facture->fac_numero }}</div></div>
  </div>
  <div class="hr"></div>
  <div class="meta">
    <div class="b">
      <div class="lab">Facture a</div>
      <div class="v"><b>{{ $facture->client->cli_nom }}</b><br>NIU {{ $facture->client->cli_niu ?: 'non communique' }}<br>{{ $facture->client->cli_adresse }}</div>
    </div>
    <div class="b" style="text-align:right">
      <div class="lab">Emission</div>
      <div class="v"><b>{{ $facture->fac_date->format('d/m/Y') }}</b><br>Echeance {{ optional($facture->fac_echeance)->format('d/m/Y') }}<br>Reglement {{ $facture->fac_mode_reglement }}</div>
    </div>
  </div>

  <table class="lines">
    <thead><tr><th>Designation</th><th>Qte</th><th>P.U. HT</th><th>Montant HT</th></tr></thead>
    <tbody>
    @foreach($facture->lignes as $l)
      <tr>
        <td class="li-name">{{ $l->produit->pro_designation }}</td>
        <td class="mono">{{ $l->lv_quantite }}</td>
        <td class="mono">{{ number_format($l->lv_prix_unitaire, 2, ',', ' ') }}</td>
        <td class="mono">{{ number_format($l->montant_ht, 2, ',', ' ') }}</td>
      </tr>
    @endforeach
    </tbody>
  </table>

  <div class="totals">
    <div class="row"><span class="muted">Sous-total HT</span><span class="mono">{{ number_format($facture->total_ht, 2, ',', ' ') }}</span></div>
    <div class="row"><span class="muted">TVA {{ rtrim(rtrim(number_format($entreprise->par_taux_taxe,2,',',''),'0'),',') }} %</span><span class="mono">{{ number_format($facture->total_tva, 2, ',', ' ') }}</span></div>
    <div class="row grand"><span>A payer</span><span class="mono">{{ number_format($facture->net_a_payer, 2, ',', ' ') }} {{ $entreprise->par_devise }}</span></div>
  </div>

  <div class="foot-min">
    <div class="legal">
      RCCM {{ $entreprise->ent_rccm }} &middot; NIU {{ $entreprise->ent_niu }} &middot; Tel {{ $entreprise->ent_telephone }} &middot; {{ $entreprise->ent_email }}<br>
      {{ $entreprise->par_pied_facture }}
    </div>
    <div style="text-align:center">
      <div style="font-size:11px;color:var(--muted)">Cachet</div>
      <div style="width:150px;height:54px;border-bottom:1px dashed #b9c2d4;margin-top:6px"></div>
    </div>
  </div>
</div>
