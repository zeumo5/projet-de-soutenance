@extends('layouts.app')
@section('titre', 'Comptabilite OHADA')

@push('styles')
<style>
  .jcards{display:grid;grid-template-columns:repeat(5,1fr);gap:12px;margin-bottom:18px}
  .jc{background:#fff;border:1px solid var(--line);border-radius:12px;padding:13px 15px;box-shadow:var(--shadow-sm)}
  .jc .code{font-size:11px;font-weight:700;color:#fff;background:var(--navy);border-radius:6px;padding:2px 8px;display:inline-block}
  .jc .lab{font-size:11.5px;color:var(--muted);margin-top:9px}
  .jc .v{font-size:16px;font-weight:700;color:var(--navy);margin-top:2px}
  .bal-eq{display:flex;align-items:center;gap:10px;border-radius:11px;padding:11px 16px;font-weight:700;font-size:13px;margin:0 20px 16px}
  .bal-ok{background:var(--green-soft);color:var(--green);border:1px solid #bfe6d3}
  .bal-ko{background:var(--red-soft);color:var(--red);border:1px solid #f1c9c2}
</style>
@endpush

@section('content')

  <div class="tabs">
    <a class="active">Ecritures</a>
    <a href="{{ route('comptabilite.grandlivre') }}">Grand livre</a>
    <a href="{{ route('comptabilite.balance') }}">Balance</a>
    <a href="{{ route('comptabilite.bilan') }}">Etats financiers</a>
  </div>

  <div class="jcards">
    @foreach($journaux as $j)
      <div class="jc"><span class="code">{{ $j->jou_code }}</span><div class="lab">{{ $j->jou_libelle }}</div><div class="v mono">{{ $j->nb }}</div></div>
    @endforeach
  </div>

  <div class="panel" style="padding:6px 0">
    <div class="panel-head" style="padding:14px 20px 4px;margin:0"><div><h3>Journal des ventes (VT)</h3><div class="sub">Ecritures generees automatiquement a chaque facture - referentiel SYSCOHADA</div></div></div>
    <table class="tbl">
      <thead><tr><th style="padding-left:20px">Date</th><th>Libelle</th><th>Compte</th><th class="r">Debit</th><th class="r" style="padding-right:20px">Credit</th></tr></thead>
      <tbody>
      @php $courant = null; @endphp
      @forelse($ecritures as $e)
        <tr @if($courant !== $e->ecr_id) style="border-top:2px solid var(--line)" @endif>
          <td style="padding-left:20px" class="mono">@if($courant !== $e->ecr_id){{ \Illuminate\Support\Carbon::parse($e->ecr_date)->format('d/m/Y') }}@endif</td>
          <td>@if($courant !== $e->ecr_id){{ $e->ecr_libelle }}@else<span class="muted" style="padding-left:18px">&hookrightarrow; {{ $e->cpt_libelle }}</span>@endif</td>
          <td><b class="mono">{{ $e->cpt_numero }}</b> {{ $e->cpt_libelle }}</td>
          <td class="r mono">{{ $e->debit > 0 ? number_format($e->debit, 2, ',', ' ') : '—' }}</td>
          <td class="r mono" style="padding-right:20px">{{ $e->credit > 0 ? number_format($e->credit, 2, ',', ' ') : '—' }}</td>
        </tr>
        @php $courant = $e->ecr_id; @endphp
      @empty
        <tr><td colspan="5" style="text-align:center;color:var(--muted);padding:30px">Aucune ecriture dans ce journal.</td></tr>
      @endforelse
      </tbody>
      <tfoot><tr style="border-top:2px solid var(--navy)"><td colspan="3" style="padding:12px 20px;font-weight:700;color:var(--navy)">Totaux du journal</td><td class="r mono" style="font-weight:700;color:var(--navy)">{{ number_format($totalDebit, 2, ',', ' ') }}</td><td class="r mono" style="font-weight:700;color:var(--navy);padding-right:20px">{{ number_format($totalCredit, 2, ',', ' ') }}</td></tr></tfoot>
    </table>
    @php $equilibre = round($totalDebit, 2) === round($totalCredit, 2); @endphp
    <div class="bal-eq {{ $equilibre ? 'bal-ok' : 'bal-ko' }}">
      @if($equilibre) Partie double respectee : total des debits = total des credits (RG11)
      @else Desequilibre detecte : verifier les ecritures (RG11) @endif
    </div>
  </div>

@endsection
