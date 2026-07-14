@extends('layouts.app')
@section('titre', 'Modifier le produit')

@section('content')
<form method="POST" action="{{ route('produits.update', $produit->pro_id) }}" enctype="multipart/form-data" style="max-width:980px">
  @csrf
  @method('PUT')
  @include('produits._form')
</form>
@endsection
