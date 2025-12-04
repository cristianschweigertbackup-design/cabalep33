@extends('layouts.app')

@section('content')
  <style>
    .auth-wrap { display:grid; grid-template-columns: 1.1fr 1fr; gap:22px; align-items:stretch; }
    @media (max-width: 980px) { .auth-wrap { grid-template-columns: 1fr; } }
    .auth-hero { position:relative; border-radius:16px; overflow:hidden; border:1px solid var(--border); background:#0f1324; box-shadow: var(--shadow); display:grid; place-items:center; text-align:center; padding:28px 18px; }
    .auth-hero::before { content:""; position:absolute; inset:0; background: radial-gradient(60% 60% at 50% 15%, rgba(59,160,255,.2), rgba(0,0,0,.5)); }
    .auth-hero-inner { position:relative; z-index:1; max-width:560px; }
    .glass-card { background: linear-gradient(180deg, var(--panel), var(--panel-2)); border:1px solid var(--border); border-radius:16px; padding:22px; box-shadow: var(--shadow); }
    .form-help { color: var(--muted); font-size: 12px; }
  </style>

  <div class="auth-wrap">
    <section class="auth-hero">
      <div class="auth-hero-inner">
        <h1 style="margin:0 0 6px">Bem-vindo de volta</h1>
        <p class="meta">Entre com seu ID e senha para acessar Nevareth.</p>
        <div class="mt-3 d-flex gap-2 justify-content-center flex-wrap">
          <a href="{{ route('register') }}" class="btn btn-outline-light">Ainda não tem conta? Crie agora</a>
        </div>
      </div>
    </section>

    <section class="glass-card">
      <h2 class="h4">Entrar</h2>
      @if (session('error'))
        <div class="alert alert-danger mt-2">{{ session('error') }}</div>
      @endif
      @if ($errors->any())
        <div class="alert alert-danger mt-2">{{ $errors->first() }}</div>
      @endif
      <form method="POST" action="{{ route('player.login.submit') }}" class="mt-2">
        @csrf
        <div class="mb-3">
          <label class="form-label">Usuário (ID)</label>
          <input type="text" name="ID" value="{{ old('ID') }}" maxlength="32" class="form-control" required>
          <div class="form-help">Use seu ID criado no registro.</div>
        </div>
        <div class="mb-3">
          <label class="form-label">Senha</label>
          <div class="input-group">
            <input type="password" id="loginPassword" name="Password" maxlength="64" class="form-control" required>
            <button class="btn btn-outline-secondary" type="button" onclick="const i=document.getElementById('loginPassword'); i.type=i.type==='password'?'text':'password'; this.innerText=i.type==='password'?'Mostrar':'Ocultar'">Mostrar</button>
          </div>
        </div>
        <div class="d-flex justify-content-between align-items-center">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label" for="remember">Lembrar</label>
          </div>
          <button class="btn btn-primary" type="submit">Entrar</button>
        </div>
      </form>
    </section>
  </div>
@endsection
