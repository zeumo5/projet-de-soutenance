@extends('layouts.app')
@section('titre', 'Clients & fournisseurs')

@section('content')

  <div class="tabs">
    <a href="{{ route('clients.index') }}">Clients</a>
    <a class="active">Fournisseurs</a>
  </div>

  @if(session('ok'))<div class="badge b-ok" style="display:inline-block;padding:8px 14px;margin-bottom:14px">{{ session('ok') }}</div>@endif

  <div class="toolbar">
    <div class="field-search">
    <input
        type="text"
        id="recherche-fournisseur"
        placeholder="Rechercher un fournisseur..."
        autocomplete="off">
</div>
    <div class="grow"></div>
    <a class="btn" href="{{ route('fournisseurs.create') }}">+ Nouveau fournisseur</a>
  </div>

  <div class="panel" style="padding:6px 0">
    <table class="tbl">
      <thead><tr><th style="padding-left:20px">Fournisseur</th><th>Produits fournis</th><th>Telephone</th><th>Email</th><th class="r" style="padding-right:20px">Actions</th></tr></thead>
      <tbody id="liste-fournisseurs">
      @forelse($fournisseurs as $f)
        <tr>
          <td style="padding-left:20px"><div class="prod"><span class="thumb">{{ strtoupper(substr($f->four_nom,0,2)) }}</span>{{ $f->four_nom }}</div></td>
          <td class="mono">{{ $f->nb_produits }} produit(s)</td>
          <td>{{ $f->four_telephone }}</td>
          <td>{{ $f->four_email }}</td>
          <td class="r" style="padding-right:20px"><a class="iconbtn" href="{{ route('fournisseurs.edit', $f->four_id) }}" title="Modifier">&#9998;</a></td>
        </tr>
      @empty
        <tr><td colspan="5" style="text-align:center;color:var(--muted);padding:30px">Aucun fournisseur enregistre.</td></tr>
      @endforelse
      </tbody>
    </table>
    <div class="pager" style="padding:10px 20px 0">
      <span>{{ $fournisseurs->total() }} fournisseurs</span>
      <div>{{ $fournisseurs->links() }}</div>
    </div>
  </div>

  @push('scripts')
<script>

document.getElementById('recherche-fournisseur')
.addEventListener('keyup', function(){

    let texte = this.value.toLowerCase();

    document.querySelectorAll('#liste-fournisseurs tr').forEach(function(ligne){

        let contenu = ligne.innerText.toLowerCase();

        if(contenu.indexOf(texte) > -1){
            ligne.style.display = '';
        }else{
            ligne.style.display = 'none';
        }

    });

});

</script>
@endpush

@endsection
