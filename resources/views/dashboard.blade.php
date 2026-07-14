@extends('layouts.app')
@section('titre', 'Tableau de bord')

@section('content')

  {{-- Indicateurs cles (KPI) : valeurs calculees par le DashboardController --}}
  <div class="kpi-grid">
    <div class="kpi">
      <div class="k-ic bg-blue">CA</div>
      <div class="k-lab">Chiffre d'affaires ({{ $periode }})</div>
      <div class="k-val mono">{{ number_format($kpi['ca'], 0, ',', ' ') }} <small style="font-size:13px;color:var(--muted)">{{ $entreprise->par_devise }}</small></div>
      <span class="k-trend {{ $kpi['ca_var'] >= 0 ? 't-up' : 't-down' }}">{{ $kpi['ca_var'] >= 0 ? '▲' : '▼' }} {{ abs($kpi['ca_var']) }} % vs mois precedent</span>
    </div>
    <div class="kpi">
      <div class="k-ic bg-green">MB</div>
      <div class="k-lab">Marge brute</div>
      <div class="k-val mono">{{ number_format($kpi['marge'], 0, ',', ' ') }} <small style="font-size:13px;color:var(--muted)">{{ $entreprise->par_devise }}</small></div>
      <span class="k-trend t-up">▲ {{ $kpi['taux_marge'] }} % de taux</span>
    </div>
    <div class="kpi">
      <div class="k-ic bg-gold">IF</div>
      <div class="k-lab">Factures impayees</div>
      <div class="k-val mono">{{ $kpi['impayees'] }} <small style="font-size:13px;color:var(--muted)">/ {{ number_format($kpi['montant_impaye'], 0, ',', ' ') }} F</small></div>
      <span class="k-trend t-down">▼ {{ $kpi['en_retard'] }} en retard</span>
    </div>
    <div class="kpi">
      <div class="k-ic bg-red">AL</div>
      <div class="k-lab">Produits en alerte</div>
      <div class="k-val mono">{{ $kpi['alertes'] }} <small style="font-size:13px;color:var(--muted)">references</small></div>
      <span class="k-trend t-down">▼ sous le seuil</span>
    </div>
  </div>

  <div class="row c2" style="display:grid;grid-template-columns:1.6fr 1fr;gap:18px">
    <div class="panel">
      <div class="panel-head">
        <div><h3>Evolution du chiffre d'affaires</h3><div class="sub">6 derniers mois</div></div>
        <span class="chip">{{ $periode }}</span>
      </div>
      <canvas id="chartCa" height="120"></canvas>
    </div>
    <div class="panel">
      <div class="panel-head"><div><h3>CA par categorie</h3><div class="sub">Repartition du mois</div></div></div>
      <canvas id="chartCat" height="160"></canvas>
    </div>
  </div>

  <div class="row c2b" style="display:grid;grid-template-columns:1fr 1fr;gap:18px">
    <div class="panel">
      <div class="panel-head"><div><h3>Produits les plus vendus</h3><div class="sub">Top du mois</div></div></div>
      <table class="tbl">
        <thead><tr><th>Produit</th><th>Vendus</th><th>CA genere</th></tr></thead>
        <tbody>
        @foreach($topProduits as $p)
          <tr>
            <td><div class="prod"><span class="thumb">{{ strtoupper(substr($p['nom'],0,2)) }}</span>{{ $p['nom'] }}</div></td>
            <td class="mono">{{ $p['qte'] }}</td>
            <td class="mono">{{ number_format($p['ca'], 0, ',', ' ') }}</td>
          </tr>
        @endforeach
        </tbody>
      </table>
    </div>
    <div class="panel">
      <div class="panel-head"><div><h3>Alertes de stock</h3><div class="sub">Reapprovisionnement conseille</div></div><span class="chip">Seuil RG5</span></div>
      <table class="tbl">
        <thead><tr><th>Produit</th><th>Stock</th><th>Seuil</th><th>Etat</th></tr></thead>
        <tbody>
        @foreach($alertes as $a)
          <tr>
            <td><div class="prod"><span class="thumb">{{ strtoupper(substr($a['nom'],0,2)) }}</span>{{ $a['nom'] }}</div></td>
            <td class="mono">{{ $a['stock'] }}</td>
            <td class="mono">{{ $a['seuil'] }}</td>
            <td><span class="badge {{ $a['stock'] < $a['seuil'] ? 'b-bad' : 'b-warn' }}">{{ $a['stock'] < $a['seuil'] ? 'Critique' : 'Faible' }}</span></td>
          </tr>
        @endforeach
        </tbody>
      </table>
    </div>
  </div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const NAVY = '#15224f', BLUE = '#1f5fd6', GOLD = '#b8923f', GREEN = '#1f9d6b';
  // Graphique du chiffre d'affaires (donnees fournies par le controleur)
  new Chart(document.getElementById('chartCa'), {
    type: 'bar',
    data: {
      labels: @json($graphCa['labels']),
      datasets: [{ data: @json($graphCa['valeurs']), backgroundColor: BLUE, borderRadius: 6, maxBarThickness: 46 }]
    },
    options: { plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true,grid:{color:'#eef1f7'}},x:{grid:{display:false}}} }
  });
  // Repartition du CA par categorie
  new Chart(document.getElementById('chartCat'), {
    type: 'doughnut',
    data: {
      labels: @json($graphCat['labels']),
      datasets: [{ data: @json($graphCat['valeurs']), backgroundColor: [BLUE, '#3f82ff', GOLD, GREEN] }]
    },
    options: { cutout:'68%', plugins:{legend:{position:'bottom',labels:{boxWidth:12,font:{size:11}}}} }
  });
</script>
@endpush
