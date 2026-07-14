@extends('layouts.app')
@section('titre', 'Comptabilite OHADA')

@push('styles')
<style>
  .bil-col h4{margin:0 0 4px;font-size:14px;color:var(--navy)}
  .bil-row{display:flex;justify-content:space-between;padding:9px 2px;border-bottom:1px solid var(--line);font-size:13px}
  .bil-row .cls{font-size:11px;color:var(--muted);font-weight:600;margin-right:8px}
  .bil-row.grp{font-weight:700;color:var(--blue);background:var(--blue-soft);border-radius:8px;padding:9px 12px;border:none;margin-top:6px}
  .bil-row.tot{font-weight:800;color:#fff;background:var(--navy);border-radius:9px;padding:12px 14px;border:none;margin-top:8px;font-size:14px}
  .eqbar{display:flex;align-items:center;gap:10px;border-radius:11px;padding:11px 16px;font-weight:700;font-size:13px;margin-top:16px}
  .eq-ok{background:var(--green-soft);color:var(--green);border:1px solid #bfe6d3}
  .eq-ko{background:var(--red-soft);color:var(--red);border:1px solid #f1c9c2}
</style>
@endpush

@section('content')

  <div class="tabs">
    <a href="{{ route('comptabilite.index') }}">Ecritures</a>
    <a href="{{ route('comptabilite.grandlivre') }}">Grand livre</a>
    <a href="{{ route('comptabilite.balance') }}">Balance</a>
    <a class="active">Etats financiers</a>
  </div>

  <div class="panel">
    <div class="panel-head"><div><h3>Bilan</h3><div class="sub">Presentation simplifiee selon le referentiel SYSCOHADA revise (en {{ $entreprise->par_devise }})</div></div></div>
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:26px">

      <div class="bil-col">
        <h4>ACTIF</h4>
        @foreach($actif as $groupe)
          <div class="bil-row grp"><span>{{ $groupe['titre'] }}</span><span></span></div>
          @forelse($groupe['lignes'] as $l)
            <div class="bil-row"><span><span class="cls">{{ $l['numero'] }}</span>{{ $l['libelle'] }}</span><span class="mono">{{ number_format($l['montant'], 0, ',', ' ') }}</span></div>
          @empty
            <div class="bil-row"><span class="muted">Neant</span><span class="mono">0</span></div>
          @endforelse
        @endforeach
        <div class="bil-row tot"><span>TOTAL ACTIF</span><span class="mono">{{ number_format($totalActif, 0, ',', ' ') }}</span></div>
      </div>

      <div class="bil-col">
        <h4>PASSIF</h4>
        @foreach($passif as $groupe)
          <div class="bil-row grp"><span>{{ $groupe['titre'] }}</span><span></span></div>
          @forelse($groupe['lignes'] as $l)
            <div class="bil-row"><span><span class="cls">{{ $l['numero'] }}</span>{{ $l['libelle'] }}</span><span class="mono">{{ number_format($l['montant'], 0, ',', ' ') }}</span></div>
          @empty
            <div class="bil-row"><span class="muted">Neant</span><span class="mono">0</span></div>
          @endforelse
        @endforeach
        <div class="bil-row tot"><span>TOTAL PASSIF</span><span class="mono">{{ number_format($totalPassif, 0, ',', ' ') }}</span></div>
      </div>

    </div>
    @php $eq = round($totalActif, 2) === round($totalPassif, 2); @endphp
    <div class="eqbar {{ $eq ? 'eq-ok' : 'eq-ko' }}">
      @if($eq) Bilan equilibre : total Actif = total Passif = {{ number_format($totalActif, 0, ',', ' ') }} {{ $entreprise->par_devise }}
      @else Ecart Actif / Passif a verifier @endif
    </div>
  </div>

@endsection
