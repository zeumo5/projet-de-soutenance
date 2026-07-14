@extends('layouts.app')
@section('titre', 'Nouveau client')

@section('content')
<form method="POST" action="{{ route('clients.store') }}" style="max-width:820px">
  @csrf
  @include('clients._form')
</form>
@endsection
