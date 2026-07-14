@extends('layouts.app')
@section('titre', 'Fiche produit')

@section('content')

  <div class="toolbar">
    <a class="btn btn-ghost" href="{{ route('produits.index') }}">Retour a la liste</a>
    <div class="grow"></div>
    <a class="btn" href="{{ route('produits.edit', $produit->pro_id) }}">Modifier ce produit</a>
  </div>

  @php
    $critique = $produit->pro_quantite == 0
        ? ['Rupture', 'b-bad']
        : ($produit->pro_quantite <= $produit->pro_seuil_alerte ? ['Stock faible', 'b-warn'] : ['En stock', 'b-ok']);
  @endphp

  <div class="panel" style="padding:22px;margin-bottom:16px">
    <div style="display:flex;align-items:center;gap:16px;margin-bottom:18px">
      <span class="thumb" style="width:54px;height:54px;font-size:18px">{{ strtoupper(substr($produit->pro_designation, 0, 2)) }}</span>
      <div>
        <div style="font-size:19px;font-weight:800;color:var(--navy)">{{ $produit->pro_designation }}</div>
        <div style="font-size:12px;color:var(--muted)">Code-barres : {{ $produit->pro_code_barre ?: 'non renseigne' }}</div>
      </div>
      <div class="grow"></div>
      <span class="badge {{ $critique[1] }}">{{ $critique[0] }}</span>
    </div>

    <div class="mini-kpi">
      <div class="m"><div class="l">Categorie</div><div class="v">{{ $produit->categorie->cat_libelle ?? 'Non classee' }}</div></div>
      <div class="m"><div class="l">Prix d'achat</div><div class="v mono">{{ number_format($produit->pro_prix_achat, 0, ',', ' ') }} {{ $entreprise->par_devise }}</div></div>
      <div class="m"><div class="l">Prix de vente</div><div class="v mono">{{ number_format($produit->pro_prix_vente, 0, ',', ' ') }} {{ $entreprise->par_devise }}</div></div>
      <div class="m"><div class="l">Quantite en stock</div><div class="v mono">{{ $produit->pro_quantite }}</div></div>
      <div class="m"><div class="l">Seuil d'alerte</div><div class="v mono">{{ $produit->pro_seuil_alerte }}</div></div>
    </div>
  </div>

  <div class="panel" style="padding:6px 0">
    <div style="padding:14px 20px 6px;font-weight:700;color:var(--navy)">Derniers mouvements de stock</div>
    <table class="tbl">
      <thead><tr><th style="padding-left:20px">Date</th><th>Type</th><th class="r">Quantite</th><th style="padding-right:20px">Motif</th></tr></thead>
      <tbody>
      @forelse($mouvements as $m)
        <tr>
          <td style="padding-left:20px">{{ \Illuminate\Support\Str::of($m->mvt_date)->substr(0, 10) }}</td>
          <td><span class="badge {{ $m->mvt_type === 'ENTREE' ? 'b-ok' : 'b-warn' }}">{{ $m->mvt_type }}</span></td>
          <td class="r mono">{{ $m->mvt_quantite }}</td>
          <td style="padding-right:20px">{{ $m->mvt_motif }}</td>
        </tr>
      @empty
        <tr><td colspan="4" style="text-align:center;color:var(--muted);padding:26px">Aucun mouvement de stock enregistre pour ce produit.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>

@endsection
