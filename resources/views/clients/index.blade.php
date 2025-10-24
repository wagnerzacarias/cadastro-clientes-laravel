@extends('layouts.app')

@section('title', 'Lista de Clientes')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1>Clientes</h1>
  <a href="{{ route('clients.create') }}" class="btn btn-primary">Novo Cliente</a>
</div>

<table class="table table-striped table-bordered">
  <thead>
    <tr>
      <th>Nome</th>
      <th>Documento</th>
      <th>Cidade / UF</th>
      <th>Telefone</th>
      <th>E-mail</th>
      <th width="150">Ações</th>
    </tr>
  </thead>
  <tbody>
    @foreach($clients as $c)
      <tr>
        <td>{{ $c->name }}</td>
        <td>{{ $c->document }}</td>
        <td>{{ $c->city }} / {{ $c->state }}</td>
        <td>{{ $c->phone }}</td>
        <td>{{ $c->email }}</td>
        <td>
          <a href="{{ route('clients.edit', $c) }}" class="btn btn-sm btn-secondary">Editar</a>
          <form action="{{ route('clients.destroy', $c) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Excluir cliente?');">
            @csrf
            @method('DELETE')
            <button class="btn btn-sm btn-danger">Excluir</button>
          </form>
        </td>
      </tr>
    @endforeach
  </tbody>
</table>

{{ $clients->links() }}
@endsection
