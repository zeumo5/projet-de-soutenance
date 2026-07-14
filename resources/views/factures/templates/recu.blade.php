<style>
.ticket{width:80mm;margin:0 auto;background:#fff;padding:8mm 6mm;color:#1c1c1c;font-size:12px;line-height:1.55}
.ticket .logo{display:block;margin:0 auto 6px;width:46px;height:46px;object-fit:contain}
.center{text-align:center}
.ticket .co{font-weight:800;font-size:15px}
.ticket .sl{font-size:10.5px;color:#666;margin-top:1px}
.cut{border:none;border-top:1px dashed #9aa0ac;margin:9px 0}
.meta-t{font-size:11px;color:#333;display:flex;justify-content:space-between}
.it{display:flex;justify-content:space-between;margin-top:4px}
.it .q{color:#666;font-size:10.5px}
.tot{display:flex;justify-content:space-between;margin-top:3px}
.grand-t{display:flex;justify-content:space-between;font-weight:800;font-size:15px;background:#15224f;color:#fff;padding:7px 9px;border-radius:6px;margin-top:7px}
.mono{font-variant-numeric:tabular-nums}
.barcode{display:block;margin:10px auto 3px;height:42px;width:80%;background:repeating-linear-gradient(90deg,#111 0 2px,#fff 2px 4px,#111 4px 5px,#fff 5px 9px)}
.thanks{text-align:center;font-size:11px;color:#666;margin-top:6px}
</style>
<div class="ticket">
  <img class="logo" src="{{ $entreprise->logoUrl() }}" alt="logo">
  <div class="center">
    <div class="co">{{ strtoupper($entreprise->ent_raison_sociale) }}</div>
    <div class="sl">{{ $entreprise->adresseComplete() }}</div>
    <div class="sl">Tel {{ $entreprise->ent_telephone }}</div>
    <div class="sl">NIU {{ $entreprise->ent_niu }}</div>
  </div>
  <hr class="cut">
  <div class="meta-t"><span>{{ $facture->fac_numero }}</span><span>{{ $facture->fac_date->format('d/m/Y H:i') }}</span></div>
  <div class="meta-t"><span>Caisse 01</span><span>Vendeur : {{ $facture->vente->utilisateur->uti_nom ?? '' }}</span></div>
  <hr class="cut">

  @foreach($facture->lignes as $l)
  <div class="it"><span>{{ $l->produit->pro_designation }}</span><span class="mono">{{ number_format($l->lv_quantite * $l->lv_prix_unitaire, 0, ',', ' ') }}</span></div>
  <div class="q">{{ $l->lv_quantite }} x {{ number_format($l->lv_prix_unitaire, 0, ',', ' ') }}</div>
  @endforeach

  <hr class="cut">
  <div class="tot"><span>Total HT</span><span class="mono">{{ number_format($facture->total_ht, 2, ',', ' ') }}</span></div>
  <div class="tot"><span>TVA {{ rtrim(rtrim(number_format($entreprise->par_taux_taxe,2,',',''),'0'),',') }} %</span><span class="mono">{{ number_format($facture->total_tva, 2, ',', ' ') }}</span></div>
  <div class="grand-t"><span>NET A PAYER</span><span class="mono">{{ number_format($facture->net_a_payer, 0, ',', ' ') }} {{ $entreprise->par_devise }}</span></div>
  @isset($facture->montant_recu)
  <div class="tot" style="margin-top:6px"><span>{{ $facture->fac_mode_reglement }}</span><span class="mono">{{ number_format($facture->montant_recu, 0, ',', ' ') }}</span></div>
  <div class="tot"><span>Rendu</span><span class="mono">{{ number_format($facture->montant_recu - $facture->net_a_payer, 0, ',', ' ') }}</span></div>
  @endisset

  <div class="barcode"></div>
  <div class="center" style="font-size:10.5px;color:#444">{{ $facture->fac_numero }}</div>
  <hr class="cut">
  <div class="thanks">Merci de votre visite<br>Marchandise vendue non reprise ni echangee</div>
</div>
