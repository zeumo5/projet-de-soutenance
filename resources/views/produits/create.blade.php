@extends('layouts.app')
@section('titre', 'Nouveau produit')

@section('content')
<form method="POST" action="{{ route('produits.store') }}" enctype="multipart/form-data" style="max-width:980px">
  @csrf
  @include('produits._form')
</form>
@endsection
