@extends('layouts.app')
@section('titre', 'Encaissements')

@section('content')

  @if(session('ok'))<div class="badge b-ok" style="display:inline-block;padding:8px 14px;margin-bottom:14px">{{ session('ok') }}</div>@endif

  @php
    $reste = $kpi['reste']; $enc = $kpi['encaisse'];
    $taux = ($enc + $reste) > 0 ? round($enc / ($enc + $reste) * 100, 1) : 0;
  @endphp
  <div class="mini-kpi">
    <div class="m"><div class="l">Reste a encaisser</div><div class="v mono" style="color:var(--gold)">{{ number_format($reste, 0, ',', ' ') }}</div></div>
    <div class="m"><div class="l">Encaisse (cumul)</div><div class="v mono" style="color:var(--green)">{{ number_format($enc, 0, ',', ' ') }}</div></div>
    <div class="m"><div class="l">Factures en retard</div><div class="v mono" style="color:var(--red)">{{ $kpi['en_retard'] }}</div></div>
    <div class="m"><div class="l">Taux de recouvrement</div><div class="v mono">{{ $taux }} %</div></div>
  </div>

  <div style="display:grid;grid-template-columns:1.5fr 1fr;gap:18px;align-items:start">

    <div class="panel" style="padding:6px 0">
      <div class="panel-head" style="padding:14px 20px 4px;margin:0"><div><h3>Factures a encaisser</h3><div class="sub">Factures impayees ou partiellement reglees</div></div></div>
      <table class="tbl">
        <thead><tr><th style="padding-left:20px">Facture</th><th>Client</th><th class="r">Du</th><th style="padding-right:20px">Echeance</th></tr></thead>
        <tbody>
        @forelse($aEncaisser as $f)
          <tr>
            <td style="padding-left:20px"><b class="mono">{{ $f->fac_numero }}</b></td>
            <td>{{ $f->client }}</td>
            <td class="r mono">{{ number_format($f->fac_montant, 0, ',', ' ') }}</td>
            <td style="padding-right:20px">{{ $f->fac_echeance ? \Illuminate\Support\Carbon::parse($f->fac_echeance)->format('d/m/Y') : '—' }}</td>
          </tr>
        @empty
          <tr><td colspan="4" style="text-align:center;color:var(--muted);padding:30px">Aucune facture en attente d'encaissement.</td></tr>
        @endforelse
        </tbody>
      </table>
    </div>

    <div class="panel">
      <div class="panel-head"><div><h3>Enregistrer un encaissement</h3><div class="sub">Genere l'ecriture au journal de banque ou de caisse</div></div></div>
      <form method="POST" action="{{ route('encaissements.store') }}">
        @csrf
        <div class="field"><label>Facture <span class="req">*</span></label>
          <select name="fac_id" required>
            <option value="">Choisir...</option>
            @foreach($aEncaisser as $f)
              <option value="{{ $f->fac_id }}">{{ $f->fac_numero }} - {{ $f->client }} ({{ number_format($f->fac_montant, 0, ',', ' ') }})</option>
            @endforeach
          </select></div>
        <div class="field"><label>Montant encaisse</label><div class="input-group"><input name="pay_montant" type="number" step="0.01" required><span class="suffix">{{ $entreprise->par_devise }}</span></div></div>
        <div class="field"><label>Mode de reglement</label>
          <select name="pay_mode">
            <option value="ESPECES">Especes (journal CA)</option>
            <option value="MOBILE_MONEY">Mobile Money (journal BQ)</option>
            <option value="VIREMENT">Virement (journal BQ)</option>
            <option value="CARTE">Carte (journal BQ)</option>
          </select></div>
        <div class="field"><label>Date</label><input name="pay_date" type="date" value="{{ date('Y-m-d') }}"></div>
        <button class="btn" type="submit" style="width:100%;justify-content:center;margin-top:6px">Valider l'encaissement</button>
      </form>
    </div>

  </div>

  <div class="panel" style="padding:6px 0;margin-top:18px">
    <div class="panel-head" style="padding:14px 20px 4px;margin:0"><div><h3>Derniers encaissements</h3><div class="sub">Paiements enregistres</div></div></div>
    <table class="tbl">
      <thead><tr><th style="padding-left:20px">Date</th><th>Facture</th><th>Client</th><th>Mode</th><th class="r" style="padding-right:20px">Montant</th></tr></thead>
      <tbody>
      @forelse($derniers as $p)
        <tr>
          <td style="padding-left:20px" class="mono">{{ \Illuminate\Support\Carbon::parse($p->pay_date)->format('d/m/Y') }}</td>
          <td class="mono">{{ $p->fac_numero }}</td>
          <td>{{ $p->client }}</td>
          <td><span class="badge b-ok">{{ ucfirst(strtolower(str_replace('_', ' ', $p->pay_mode))) }}</span></td>
          <td class="r mono" style="padding-right:20px">{{ number_format($p->pay_montant, 0, ',', ' ') }}</td>
        </tr>
      @empty
        <tr><td colspan="5" style="text-align:center;color:var(--muted);padding:24px">Aucun encaissement enregistre.</td></tr>
      @endforelse
      </tbody>
    </table>
  </div>

@endsection
