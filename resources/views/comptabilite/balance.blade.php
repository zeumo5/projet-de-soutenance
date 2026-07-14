@extends('layouts.app')
@section('titre', 'Comptabilite OHADA')

@push('styles')
<style>
  .bal-eq{display:flex;align-items:center;gap:10px;border-radius:11px;padding:11px 16px;font-weight:700;font-size:13px;margin:0 20px 16px}
  .bal-ok{background:var(--green-soft);color:var(--green);border:1px solid #bfe6d3}
  .bal-ko{background:var(--red-soft);color:var(--red);border:1px solid #f1c9c2}
</style>
@endpush

@section('content')

  <div class="tabs">
    <a href="{{ route('comptabilite.index') }}">Ecritures</a>
    <a href="{{ route('comptabilite.grandlivre') }}">Grand livre</a>
    <a class="active">Balance</a>
    <a href="{{ route('comptabilite.bilan') }}">Etats financiers</a>
  </div>

  <div class="panel" style="padding:6px 0">
    <div class="panel-head" style="padding:14px 20px 4px;margin:0"><div><h3>Balance generale des comptes</h3><div class="sub">Plan de comptes SYSCOHADA</div></div></div>
    <table class="tbl">
      <thead><tr><th style="padding-left:20px">Compte</th><th>Intitule</th><th class="r">Mouvement debit</th><th class="r">Mouvement credit</th><th class="r">Solde debiteur</th><th class="r" style="padding-right:20px">Solde crediteur</th></tr></thead>
      <tbody>
      @foreach($comptes as $c)
        <tr>
          <td style="padding-left:20px"><b class="mono">{{ $c->cpt_numero }}</b></td>
          <td>{{ $c->cpt_libelle }}</td>
          <td class="r mono">{{ $c->mvt_debit > 0 ? number_format($c->mvt_debit, 0, ',', ' ') : '—' }}</td>
          <td class="r mono">{{ $c->mvt_credit > 0 ? number_format($c->mvt_credit, 0, ',', ' ') : '—' }}</td>
          <td class="r mono">{{ $c->solde_debiteur > 0 ? number_format($c->solde_debiteur, 0, ',', ' ') : '—' }}</td>
          <td class="r mono" style="padding-right:20px">{{ $c->solde_crediteur > 0 ? number_format($c->solde_crediteur, 0, ',', ' ') : '—' }}</td>
        </tr>
      @endforeach
      </tbody>
      <tfoot><tr style="border-top:2px solid var(--navy)">
        <td colspan="2" style="padding:13px 20px;font-weight:700;color:var(--navy)">Totaux</td>
        <td class="r mono" style="font-weight:700;color:var(--navy)">{{ number_format($totaux['debit'], 0, ',', ' ') }}</td>
        <td class="r mono" style="font-weight:700;color:var(--navy)">{{ number_format($totaux['credit'], 0, ',', ' ') }}</td>
        <td class="r mono" style="font-weight:700;color:var(--navy)">{{ number_format($totaux['sd'], 0, ',', ' ') }}</td>
        <td class="r mono" style="font-weight:700;color:var(--navy);padding-right:20px">{{ number_format($totaux['sc'], 0, ',', ' ') }}</td>
      </tr></tfoot>
    </table>
    @php $eq = round($totaux['debit'],2) === round($totaux['credit'],2) && round($totaux['sd'],2) === round($totaux['sc'],2); @endphp
    <div class="bal-eq {{ $eq ? 'bal-ok' : 'bal-ko' }}">
      @if($eq) Balance equilibree : total debit = total credit, et total des soldes debiteurs = total des soldes crediteurs
      @else Desequilibre detecte : verifier les ecritures @endif
    </div>
  </div>

@endsection
