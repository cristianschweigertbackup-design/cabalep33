@extends('layouts.app')

@section('content')
  <div class="stack" style="max-width:760px;margin:0 auto">
    <h1>Criar Conta</h1>
    <p class="meta">Use apenas letras, números e _ no usuário. Senha 6–32 caracteres.</p>

    @if(session('error'))
      <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('register.submit') }}" class="stack">
      @csrf
      <div class="row g-3">
        <div class="col-12 col-md-6">
          <label class="form-label">Usuário (ID)</label>
          <input type="text" name="id" value="{{ old('id') }}" maxlength="32" class="form-control @error('id') is-invalid @enderror" required>
          @error('id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12 col-md-6">
          <label class="form-label">E-mail</label>
          <input type="email" name="email" value="{{ old('email') }}" maxlength="200" class="form-control @error('email') is-invalid @enderror" required>
          @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12 col-md-6">
          <label class="form-label">Senha</label>
          <input type="password" name="password" maxlength="32" class="form-control @error('password') is-invalid @enderror" required>
          @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12 col-md-6">
          <label class="form-label">Confirmar Senha</label>
          <input type="password" name="password_confirmation" maxlength="32" class="form-control" required>
        </div>
        <div class="col-12 col-md-6">
          <label class="form-label">Nome</label>
          <input type="text" name="name" value="{{ old('name') }}" maxlength="150" class="form-control @error('name') is-invalid @enderror" required>
          @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-12 col-md-6">
          <label class="form-label">Código de Referência (opcional)</label>
          <input type="text" name="refercode" value="{{ old('refercode') }}" maxlength="50" class="form-control @error('refercode') is-invalid @enderror">
          @error('refercode')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
      </div>

      <div class="form-check mt-2">
        <input class="form-check-input" type="checkbox" value="1" id="terms" required>
        <label class="form-check-label" for="terms">
          Concordo com os termos e políticas do servidor.
        </label>
      </div>

      <div class="d-flex gap-2 mt-3">
        <button class="btn btn-primary" type="submit">Criar Conta</button>
        <a class="btn btn-outline-secondary" href="{{ route('player.login') }}">Já tenho conta</a>
      </div>
    </form>
  </div>
@endsection

