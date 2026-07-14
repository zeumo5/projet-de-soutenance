@extends('layouts.app')
@section('titre', 'Rapports & KPI')

@push('styles')
<style>
  .cr-row{display:flex;justify-content:space-between;padding:9px 2px;border-bottom:1px solid var(--line);font-size:13px}
  .cr-row.sum{font-weight:700;color:var(--navy);border-bottom:2px solid var(--navy)}
  .cr-row.res{background:var(--green-soft);color:var(--green);font-weight:800;border:none;border-radius:9px;padding:11px 14px;margin-top:8px}
  .neg-v{color:var(--red)}
</style>
@endpush

@section('content')

  @php
    $ca = $compteResultat['ventes']; $cout = $compteResultat['cout_achat']; $marge = $compteResultat['marge'];
    $tauxMarge = $ca > 0 ? round($marge / $ca * 100, 1) : 0;
  @endphp

  <div class="kpi-grid">
    <div class="kpi"><div class="k-ic bg-blue">CA</div><div class="k-lab">Chiffre d'affaires {{ $annee }}</div><div class="k-val mono">{{ number_format($ca, 0, ',', ' ') }}</div></div>
    <div class="kpi"><div class="k-ic bg-gold">CA</div><div class="k-lab">Cout d'achat des marchandises</div><div class="k-val mono">{{ number_format($cout, 0, ',', ' ') }}</div></div>
    <div class="kpi"><div class="k-ic bg-green">MB</div><div class="k-lab">Marge commerciale</div><div class="k-val mono">{{ number_format($marge, 0, ',', ' ') }}</div><span class="k-trend t-up">▲ {{ $tauxMarge }} % du CA</span></div>
    <div class="kpi"><div class="k-ic bg-red">CR</div><div class="k-lab">Creances en cours (411)</div><div class="k-val mono">{{ number_format($creances, 0, ',', ' ') }}</div></div>
  </div>

  <div class="row c2b" style="display:grid;grid-template-columns:1fr 1fr;gap:18px">
    <div class="panel">
      <div class="panel-head"><div><h3>Compte de resultat simplifie</h3><div class="sub">Exercice {{ $annee }} - referentiel SYSCOHADA</div></div></div>
      <div class="cr-row"><span class="muted">Ventes de marchandises (701)</span><span class="mono">{{ number_format($ca, 0, ',', ' ') }}</span></div>
      <div class="cr-row"><span class="muted">Cout d'achat des marchandises (601)</span><span class="mono neg-v">- {{ number_format($cout, 0, ',', ' ') }}</span></div>
      <div class="cr-row res"><span>Marge commerciale</span><span class="mono">+ {{ number_format($marge, 0, ',', ' ') }} {{ $entreprise->par_devise }}</span></div>
    </div>

    <div class="panel">
      <div class="panel-head"><div><h3>Meilleurs clients</h3><div class="sub">Par chiffre d'affaires</div></div></div>
      <table class="tbl">
        <thead><tr><th>Client</th><th class="r">CA</th><th class="r">Part</th></tr></thead>
        <tbody>
        @forelse($topClients as $c)
          <tr>
            <td><div class="prod"><span class="thumb">{{ strtoupper(substr($c->cli_nom,0,2)) }}</span>{{ $c->cli_nom }}</div></td>
            <td class="r mono">{{ number_format($c->ca, 0, ',', ' ') }}</td>
            <td class="r mono">{{ $ca > 0 ? round($c->ca / $ca * 100) : 0 }} %</td>
          </tr>
        @empty
          <tr><td colspan="3" style="text-align:center;color:var(--muted);padding:24px">Pas encore de ventes.</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>
  </div>

@endsection
