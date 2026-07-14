@extends('layouts.app')
@section('titre', 'Factures')

@section('content')

  <div class="mini-kpi">
    <div class="m"><div class="l">Total facture</div><div class="v mono">{{ number_format($kpi['total'], 0, ',', ' ') }}</div></div>
    <div class="m"><div class="l">Encaisse</div><div class="v mono" style="color:var(--green)">{{ number_format($kpi['encaisse'], 0, ',', ' ') }}</div></div>
    <div class="m"><div class="l">Reste a encaisser</div><div class="v mono" style="color:var(--gold)">{{ number_format($kpi['impaye'], 0, ',', ' ') }}</div></div>
    <div class="m"><div class="l">Factures emises</div><div class="v mono">{{ $kpi['nb'] }}</div></div>
  </div>

  <div class="toolbar">
    <div class="field-search"><input placeholder="Numero de facture ou client..."></div>
    <select class="select"><option>Tous les statuts</option><option>Payee</option><option>Partielle</option><option>Impayee</option></select>
    <div class="grow"></div>
    <a class="btn btn-ghost" href="{{ route('encaissements.index') }}">Encaissements</a>
    <a class="btn" href="{{ route('ventes.pos') }}">+ Nouvelle vente</a>
  </div>

  <div class="panel" style="padding:6px 0">
    <table class="tbl">
      <thead><tr><th style="padding-left:20px">Numero</th><th>Date</th><th>Client</th><th>Echeance</th><th class="r">Montant TTC</th><th>Statut</th><th class="r" style="padding-right:20px">Actions</th></tr></thead>
      <tbody>
      @forelse($factures as $f)
        @php $st = ['PAYEE'=>['Payee','b-ok'],'PARTIELLE'=>['Partielle','b-warn'],'IMPAYEE'=>['Impayee','b-bad']][$f->fac_statut] ?? ['—','b-ok']; @endphp
        <tr>
          <td style="padding-left:20px"><b class="mono">{{ $f->fac_numero }}</b></td>
          <td class="mono">{{ \Illuminate\Support\Carbon::parse($f->fac_date)->format('d/m/Y') }}</td>
          <td>{{ $f->client }}</td>
          <td class="mono">{{ $f->fac_echeance ? \Illuminate\Support\Carbon::parse($f->fac_echeance)->format('d/m/Y') : '—' }}</td>
          <td class="r mono">{{ number_format($f->fac_montant, 0, ',', ' ') }}</td>
          <td><span class="badge {{ $st[1] }}">{{ $st[0] }}</span></td>
          <td class="r" style="padding-right:20px">
            <a class="iconbtn" href="{{ route('factures.show', $f->fac_id) }}" title="Voir">&#128065;</a>
            <a class="iconbtn" href="{{ route('factures.pdf', $f->fac_id) }}" title="PDF">&#11015;</a>
          </td>
        </tr>
      @empty
        <tr><td colspan="7" style="text-align:center;color:var(--muted);padding:30px">Aucune facture emise.</td></tr>
      @endforelse
      </tbody>
    </table>
    <div class="pager" style="padding:10px 20px 0">
      <span>{{ $factures->total() }} factures</span>
      <div>{{ $factures->links() }}</div>
    </div>
  </div>

@endsection
