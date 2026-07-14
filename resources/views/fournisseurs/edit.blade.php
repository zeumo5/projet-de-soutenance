@extends('layouts.app')
@section('titre', 'Modifier le fournisseur')

@section('content')
<form method="POST" action="{{ route('fournisseurs.update', $fournisseur->four_id) }}" style="max-width:820px">
  @csrf
  @method('PUT')
  @include('fournisseurs._form')
</form>
@endsection
