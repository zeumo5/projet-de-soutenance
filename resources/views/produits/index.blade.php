@extends('layouts.app')
@section('titre', 'Produits & stock')

@section('content')

  <div class="mini-kpi">
    <div class="m"><div class="l">References actives</div><div class="v mono">{{ number_format($stats['total'], 0, ',', ' ') }}</div></div>
    <div class="m"><div class="l">Valeur du stock (achat)</div><div class="v mono">{{ number_format($stats['valeur_stock'], 0, ',', ' ') }}</div></div>
    <div class="m"><div class="l">Produits en alerte</div><div class="v mono" style="color:var(--red)">{{ $stats['alertes'] }}</div></div>
    <div class="m"><div class="l">Ruptures</div><div class="v mono" style="color:var(--red)">{{ $stats['ruptures'] }}</div></div>
  </div>

  <form class="toolbar" method="GET">
    <div class="field-search"><input name="q" value="{{ request('q') }}" placeholder="Rechercher un produit, un code-barres..."></div>
    <select class="select" name="categorie" onchange="this.form.submit()">
      <option value="">Toutes les categories</option>
      @isset($categories)@foreach($categories as $c)<option value="{{ $c->cat_id }}" @selected(request('categorie')==$c->cat_id)>{{ $c->cat_libelle }}</option>@endforeach @endisset
    </select>
    <div class="grow"></div>
    <a class="btn" href="{{ route('produits.create') }}">+ Ajouter un produit</a>
  </form>

  <div class="panel" style="padding:6px 0">
    <table class="tbl">
      <thead><tr><th style="padding-left:20px">Produit</th><th>Categorie</th><th class="r">Prix achat</th><th class="r">Prix vente</th><th>Stock</th><th>Etat</th><th class="r" style="padding-right:20px">Actions</th></tr></thead>
      <tbody>
      @forelse($produits as $p)
        @php
          $critique = $p->pro_quantite == 0 ? ['Rupture','b-bad'] : ($p->pro_quantite <= $p->pro_seuil_alerte ? ['Faible','b-warn'] : ['En stock','b-ok']);
          $ratio = $p->pro_seuil_alerte > 0 ? min(100, round($p->pro_quantite / max($p->pro_seuil_alerte*4,1) * 100)) : 90;
        @endphp
        <tr>
          <td style="padding-left:20px"><div class="prod"><span class="thumb">{{ strtoupper(substr($p->pro_designation,0,2)) }}</span><div>{{ $p->pro_designation }}<div style="font-size:11px;color:var(--muted)">{{ $p->pro_code_barre }}</div></div></div></td>
          <td>{{ $p->categorie->cat_libelle ?? '-' }}</td>
          <td class="r mono">{{ number_format($p->pro_prix_achat, 0, ',', ' ') }}</td>
          <td class="r mono">{{ number_format($p->pro_prix_vente, 0, ',', ' ') }}</td>
          <td><div style="display:flex;align-items:center;gap:8px"><b class="mono">{{ $p->pro_quantite }}</b><div class="bar-line" style="width:70px"><i style="width:{{ $ratio }}%"></i></div></div></td>
          <td><span class="badge {{ $critique[1] }}">{{ $critique[0] }}</span></td>
          <td class="r" style="padding-right:20px"><a class="iconbtn" href="{{ route('produits.edit', $p->pro_id) }}">&#9998;</a> <a class="iconbtn" href="{{ route('produits.show', $p->pro_id) }}">&#128065;</a></td>
        </tr>
      @empty
        <tr><td colspan="7" style="text-align:center;color:var(--muted);padding:30px">Aucun produit enregistre.</td></tr>
      @endforelse
      </tbody>
    </table>
    <div class="pager" style="padding:10px 20px 0">
      <span>{{ $produits->total() }} produits</span>
      <div>{{ $produits->links() }}</div>
    </div>
  </div>

@endsection
