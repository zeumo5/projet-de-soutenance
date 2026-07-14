@extends('layouts.app')
@section('titre', 'Clients & fournisseurs')

@section('content')

  <div class="tabs"><a class="active">Clients</a><a href="{{ route('fournisseurs.index') }}">Fournisseurs</a></div>

  @if(session('ok'))<div class="badge b-ok" style="display:inline-block;padding:8px 14px;margin-bottom:14px">{{ session('ok') }}</div>@endif

  <div class="toolbar">
   <div class="field-search">
    <input
        type="text"
        id="recherche-client"
        placeholder="Rechercher un client..."
        autocomplete="off">
</div>
    <div class="grow"></div>
    <a class="btn" href="{{ route('clients.create') }}">+ Nouveau client</a>
  </div>

  <div class="panel" style="padding:6px 0">
    <table class="tbl">
      <thead><tr><th style="padding-left:20px">Client</th><th>NIU</th><th>Telephone</th><th class="r">CA total</th><th class="r">Solde</th><th>Statut</th><th class="r" style="padding-right:20px">Actions</th></tr></thead>
      <tbody  id="liste-clients">
      @forelse($clients as $c)
        @php $statut = $c->solde_du == 0 ? ['A jour','b-ok'] : ($c->solde_du > 300000 ? ['En retard','b-bad'] : ['A relancer','b-warn']); @endphp
        <tr>
          <td style="padding-left:20px"><div class="prod"><span class="thumb">{{ strtoupper(substr($c->cli_nom,0,2)) }}</span>{{ $c->cli_nom }}</div></td>
          <td class="mono">{{ $c->cli_niu ?: 'non communique' }}</td>
          <td>{{ $c->cli_telephone }}</td>
          <td class="r mono">{{ number_format($c->ca_total, 0, ',', ' ') }}</td>
          <td class="r mono" style="color:{{ $c->solde_du > 0 ? 'var(--gold)' : 'inherit' }}">{{ number_format($c->solde_du, 0, ',', ' ') }}</td>
          <td><span class="badge {{ $statut[1] }}">{{ $statut[0] }}</span></td>
          <td class="r" style="padding-right:20px"><a class="iconbtn" href="{{ route('clients.edit', $c->cli_id) }}" title="Modifier">&#9998;</a></td>
        </tr>
      @empty
        <tr><td colspan="7" style="text-align:center;color:var(--muted);padding:30px">Aucun client enregistre.</td></tr>
      @endforelse
      </tbody>
    </table>
    <div class="pager" style="padding:10px 20px 0">
      <span>{{ $clients->total() }} clients</span>
      <div>{{ $clients->links() }}</div>
    </div>
  </div>

@push('scripts')
<script>

document.getElementById('recherche-client')
.addEventListener('keyup', function(){

    let texte = this.value.toLowerCase().trim();

    document.querySelectorAll('#liste-clients tr').forEach(function(ligne){

        // On ignore la ligne "Aucun client enregistré"
        if(ligne.children.length <= 1){
            return;
        }

        let contenu = ligne.textContent.toLowerCase();

        ligne.style.display = contenu.includes(texte)
            ? ''
            : 'none';

    });

});

</script>
@endpush

@endsection
