@extends('layouts.app')

@section('title', 'Detalhes do Cliente')

@section('content')
<h1>Detalhes</h1>

<ul class="list-group">
  <li class="list-group-item"><strong>Nome:</strong> {{ $client->name }}</li>
  <li class="list-group-item"><strong>Documento:</strong> {{ $client->document }}</li>
  <li class="list-group-item"><strong>Endereço:</strong> {{ $client->street }}, {{ $client->number }} - {{ $client->neighborhood }} - {{ $client->city }}/{{ $client->state }}</li>
  <li class="list-group-item"><strong>CEP:</strong> {{ $client->cep }}</li>
  <li class="list-group-item"><strong>Telefone:</strong> {{ $client->phone }}</li>
  <li class="list-group-item"><strong>E-mail:</strong> {{ $client->email }}</li>
</ul>

<a href="{{ route('clients.index') }}" class="btn btn-secondary mt-3">Voltar</a>
@endsection
