@extends('layouts.app')

@section('title', 'Novo Cliente')

@section('content')
<h1>Novo Cliente</h1>

@if ($errors->any())
  <div class="alert alert-danger">
    <ul class="mb-0">
      @foreach ($errors->all() as $err)
        <li>{{ $err }}</li>
      @endforeach
    </ul>
  </div>
@endif

<form action="{{ route('clients.store') }}" method="POST">
  @csrf

  <div class="row mb-3">
    <div class="col-md-6">
      <label class="form-label">Nome *</label>
      <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">CPF/CNPJ *</label>
      <input type="text" name="document" value="{{ old('document') }}" class="form-control" required>
    </div>
  </div>

  <div class="row mb-3">
    <div class="col-md-3">
      <label class="form-label">CEP</label>
      <input type="text" id="cep" name="cep" value="{{ old('cep') }}" class="form-control" maxlength="9">
    </div>
    <div class="col-md-6">
      <label class="form-label">Rua</label>
      <input type="text" id="street" name="street" value="{{ old('street') }}" class="form-control">
    </div>
    <div class="col-md-3">
      <label class="form-label">Número</label>
      <input type="text" name="number" value="{{ old('number') }}" class="form-control">
    </div>
  </div>

  <div class="row mb-3">
    <div class="col-md-4">
      <label class="form-label">Bairro</label>
      <input type="text" id="neighborhood" name="neighborhood" value="{{ old('neighborhood') }}" class="form-control">
    </div>
    <div class="col-md-4">
      <label class="form-label">Cidade</label>
      <input type="text" id="city" name="city" value="{{ old('city') }}" class="form-control">
    </div>
    <div class="col-md-2">
      <label class="form-label">Estado</label>
      <input type="text" id="state" name="state" value="{{ old('state') }}" class="form-control" maxlength="2">
    </div>
  </div>

  <div class="row mb-3">
    <div class="col-md-4">
      <label class="form-label">Telefone</label>
      <input type="text" name="phone" value="{{ old('phone') }}" class="form-control">
    </div>
    <div class="col-md-4">
      <label class="form-label">E-mail</label>
      <input type="email" name="email" value="{{ old('email') }}" class="form-control">
    </div>
  </div>

  <button class="btn btn-primary">Salvar</button>
  <a href="{{ route('clients.index') }}" class="btn btn-secondary">Cancelar</a>
</form>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    if (window.initViaCep) {
      initViaCep({
        cepFieldId: 'cep',
        streetFieldId: 'street',
        neighborhoodFieldId: 'neighborhood',
        cityFieldId: 'city',
        stateFieldId: 'state'
      });
    }
  });
</script>
@endsection
