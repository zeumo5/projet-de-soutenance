@php
  // Entreprise active : disponible sur toutes les pages pour la barre laterale.
  $entreprise = $entreprise ?? \App\Models\Entreprise::find(optional(auth()->user())->ent_id);
@endphp
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>StockFactPME @hasSection('titre') - @yield('titre') @endif</title>
  <link rel="stylesheet" href="{{ asset('css/app.css') }}">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  @stack('styles')
</head>
<body>
<div class="app">

  <aside class="sidebar">
    <div class="brand">
      <img src="{{ $entreprise->logoUrl() ?? asset('img/logo.png') }}" alt="logo">
      <div>
        <div class="bn">StockFactPME</div>
        <div class="bt">Gestion &amp; comptabilite</div>
      </div>
    </div>

    <div class="nav-group">Pilotage</div>
    <nav class="nav">
      <a class="{{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Tableau de bord</a>
      <a class="{{ request()->routeIs('rapports.*') ? 'active' : '' }}" href="{{ route('rapports.index') }}">Rapports &amp; KPI</a>
    </nav>

    <div class="nav-group">Exploitation</div>
    <nav class="nav">
      <a class="{{ request()->routeIs('produits.*') ? 'active' : '' }}" href="{{ route('produits.index') }}">Produits &amp; stock</a>
      <a class="{{ request()->routeIs('ventes.*') ? 'active' : '' }}" href="{{ route('ventes.pos') }}">Point de vente</a>
      <a class="{{ request()->routeIs('factures.*') ? 'active' : '' }}" href="{{ route('factures.apercu') }}">Factures</a>
      <a class="{{ request()->routeIs('clients.*') ? 'active' : '' }}" href="{{ route('clients.index') }}">Clients &amp; fournisseurs</a>
    </nav>

    <div class="nav-group">Finance</div>
    <nav class="nav">
      <a class="{{ request()->routeIs('comptabilite.*') ? 'active' : '' }}" href="{{ route('comptabilite.index') }}">Comptabilite OHADA</a>
      <a class="{{ request()->routeIs('configuration.*') ? 'active' : '' }}" href="{{ route('configuration.entreprise') }}">Configuration</a>
    </nav>

    <div class="foot">Entreprise active<br><b style="color:#fff">{{ $entreprise->ent_raison_sociale }}</b></div>
  </aside>

  <div class="main">
    <header class="topbar">
      <div class="page-title">@yield('titre', 'Tableau de bord')</div>
      <div class="spacer"></div>
      <div class="search">Rechercher un produit, une facture...</div>
      <div class="avatar">{{ strtoupper(substr(auth()->user()->uti_nom ?? 'EJ', 0, 2)) }}</div>
      <div class="user-mini">
        <b>{{ auth()->user()->uti_nom ?? 'Edith J.' }}</b>
        <span>{{ auth()->user()->role->rol_libelle ?? 'Administrateur' }}</span>
      </div>
    </header>

    <div class="content">
      @yield('content')
    </div>
  </div>
</div>
@stack('scripts')
</body>
</html>
