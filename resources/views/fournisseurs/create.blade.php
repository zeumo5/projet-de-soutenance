@extends('layouts.app')
@section('titre', 'Nouveau fournisseur')

@section('content')
<form method="POST" action="{{ route('fournisseurs.store') }}" style="max-width:820px">
  @csrf
  @include('fournisseurs._form')
</form>
@endsection
