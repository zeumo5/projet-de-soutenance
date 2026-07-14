@extends('layouts.app')
@section('titre', 'Comptabilite OHADA')

@push('styles')
<style>
  .acc-head{display:flex;align-items:center;gap:12px;padding:12px 20px;background:var(--bg);border-radius:11px;margin:0 20px 6px}
  .acc-head .code{font-size:13px;font-weight:700;color:#fff;background:var(--navy);border-radius:7px;padding:4px 11px}
  .acc-head .solde{margin-left:auto;font-size:13px;color:var(--muted)}
  .acc-head .solde b{color:var(--navy);font-size:15px}
</style>
@endpush

@section('content')

  <div class="tabs">
    <a href="{{ route('comptabilite.index') }}">Ecritures</a>
    <a class="active">Grand livre</a>
    <a href="{{ route('comptabilite.balance') }}">Balance</a>
    <a href="{{ route('comptabilite.bilan') }}">Etats financiers</a>
  </div>

  <form method="GET" style="margin-bottom:14px">
    <select class="select" name="compte" onchange="this.form.submit()">
      @foreach($comptes as $c)
        <option value="{{ $c->cpt_numero }}" @selected($cpt == $c->cpt_numero)>Compte {{ $c->cpt_numero }} - {{ $c->cpt_libelle }}</option>
      @endforeach
    </select>
  </form>

  <div class="panel" style="padding:14px 0 6px">
    <div class="acc-head"><span class="code">{{ $cpt }}</span>
      <div><b style="color:var(--navy)">{{ $intitule }}</b><div class="sub">Mouvements de l'exercice</div></div>
      <div class="solde">Solde {{ $solde >= 0 ? 'debiteur' : 'crediteur' }} : <b class="mono">{{ number_format(abs($solde), 0, ',', ' ') }} {{ $entreprise->par_devise }}</b></div>
    </div>
    <table class="tbl">
      <thead><tr><th style="padding-left:20px">Date</th><th>Journal</th><th>Libelle</th><th class="r">Debit</th><th class="r">Credit</th><th class="r" style="padding-right:20px">Solde</th></tr></thead>
      <tbody>
      @forelse($lignes as $l)
        <tr>
          <td style="padding-left:20px" class="mono">{{ \Illuminate\Support\Carbon::parse($l->ecr_date)->format('d/m/Y') }}</td>
          <td class="mono">{{ $l->jou_code }}</td>
          <td>{{ $l->ecr_libelle }}</td>
          <td class="r mono">{{ $l->debit > 0 ? number_format($l->debit, 0, ',', ' ') : '—' }}</td>
          <td class="r mono">{{ $l->credit > 0 ? number_format($l->credit, 0, ',', ' ') : '—' }}</td>
          <td class="r mono" style="padding-right:20px">{{ number_format($l->solde, 0, ',', ' ') }}</td>
        </tr>
      @empty
        <tr><td colspan="6" style="text-align:center;color:var(--muted);padding:30px">Aucun mouvement sur ce compte.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>

@endsection
