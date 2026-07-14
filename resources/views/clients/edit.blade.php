@extends('layouts.app')
@section('titre', 'Modifier le client')

@section('content')
<form method="POST" action="{{ route('clients.update', $client->cli_id) }}" style="max-width:820px">
  @csrf
  @method('PUT')
  @include('clients._form')
</form>
@endsection
