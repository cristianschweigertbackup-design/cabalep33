@extends('layouts.app')

@section('content')
  <style>
    .reg-grid{display:grid;grid-template-columns:1.15fr 1fr;gap:24px;align-items:stretch}
    @media (max-width:1100px){.reg-grid{grid-template-columns:1fr}}
    .panel{background:linear-gradient(180deg,var(--panel),var(--panel-2));border:1px solid var(--border);border-radius:16px;box-shadow:var(--shadow)}
    .panel .hd{padding:18px 18px 0}
    .panel .bd{padding:18px}
    .hero{position:relative;overflow:hidden}
    .hero::before{content:"";position:absolute;inset:0;background:radial-gradient(60% 60% at 70% -10%,rgba(59,160,255,.18),transparent 60%),radial-gradient(60% 60% at 15% 0%,rgba(110,231,183,.14),transparent 60%);z-index:0}
    .hero::after{content:"";position:absolute;inset:0;background-image:url('{{ asset('images/register-hero.svg') }}');background-size:cover;background-position:center;opacity:.5;z-index:0}
    .hero-inner{position:relative;z-index:1;padding:32px 22px 28px;display:grid;place-items:center;text-align:center;min-height:380px}
    .badges{display:flex;gap:8px;flex-wrap:wrap;justify-content:center;margin-bottom:10px}
    .badge-k{padding:6px 10px;border-radius:999px;background:rgba(26,30,49,.7);border:1px solid rgba(255,255,255,.08);color:var(--muted)}
    .steps{display:grid;gap:10px;margin-top:12px;max-width:720px}
    .step{display:flex;gap:10px;align-items:flex-start}
    .step i{width:22px;height:22px;border-radius:999px;background:linear-gradient(135deg,var(--brand),var(--accent));color:#0a0c16;display:inline-grid;place-items:center;font-weight:900;box-shadow:0 6px 18px rgba(59,160,255,.28)}
    .meter{height:6px;border-radius:999px;background:#171a2e;border:1px solid var(--border);overflow:hidden}
    .meter>i{display:block;height:100%;width:0%;background:linear-gradient(90deg,#ef4444,#f59e0b,#22c55e);transition:width .25s ease}

    /* Compact form tweaks */
    .form-compact .form-label{margin-bottom:4px;font-size:.88rem}
    .form-compact .form-control, .form-compact .form-select{padding:6px 10px;font-size:.9rem;line-height:1.2;border-radius:8px}
    .form-compact .input-group .btn{padding:6px 10px;font-size:.8rem;border-radius:8px}
    .form-compact .form-text{font-size:.78rem}
    .form-compact .row.g-3{row-gap:10px}
    .form-compact .d-flex.gap-2 > .btn{padding:8px 12px;border-radius:8px}
  </style>

  <div class="reg-grid">
    <section class="panel hero">
      <div class="hero-inner">
        <div class="badges">
          <span class="badge-k">Verificação por e‑mail</span>
          <span class="badge-k">Proteção Anti‑Cheat</span>
          <span class="badge-k">Suporte ativo</span>
        </div>
        <h1 style="margin:0 0 6px">Junte‑se a {{ config('app.name') }}</h1>
        <p class="meta" style="max-width:720px">Crie sua conta com segurança. Em segundos você recebe o link de ativação por e‑mail e já pode entrar em Nevareth.</p>
        <div class="steps">
          <div class="step"><i>1</i><div>Preencha ID, e‑mail, senha e nome — simples e direto.</div></div>
          <div class="step"><i>2</i><div>Confirme a mensagem que enviamos para o seu e‑mail.</div></div>
          <div class="step"><i>3</i><div>Faça login e comece a sua jornada.</div></div>
        </div>
      </div>
    </section>

    <section class="panel">
      <div class="hd"><h2 class="h4 m-0">Criar Conta</h2></div>
      <div class="bd form-compact">
        @if(session('error'))
          <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if(session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <form method="POST" action="{{ route('register.submit') }}">
          @csrf
          <div class="row g-3">
            <div class="col-12 col-md-6">
              <label class="form-label">Usuário (ID)</label>
              <input type="text" name="id" value="{{ old('id') }}" maxlength="32" class="form-control @error('id') is-invalid @enderror" placeholder="Ex.: Ghost123" required>
              @error('id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label">E‑mail</label>
              <input type="email" name="email" value="{{ old('email') }}" maxlength="200" class="form-control @error('email') is-invalid @enderror" placeholder="seu@email.com" required>
              @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label">Senha</label>
              <div class="input-group">
                <input type="password" id="regPass" name="password" maxlength="32" class="form-control @error('password') is-invalid @enderror" required>
                <button class="btn btn-outline-secondary" type="button" onclick="const i=document.getElementById('regPass'); i.type=i.type==='password'?'text':'password'; this.innerText=i.type==='password'?'Mostrar':'Ocultar'">Mostrar</button>
              </div>
              <div class="meter mt-2"><i id="passMeter"></i></div>
              <div class="form-text">6–32 caracteres. Misture letras maiúsculas, minúsculas, números e símbolos.</div>
              @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label">Confirmar Senha</label>
              <input type="password" id="regPass2" name="password_confirmation" maxlength="32" class="form-control" required>
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label">Nome</label>
              <input type="text" name="name" value="{{ old('name') }}" maxlength="150" class="form-control @error('name') is-invalid @enderror" placeholder="Seu nome" required>
              @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12 col-md-6">
              <label class="form-label">Código de Referência (opcional)</label>
              <input type="text" name="refercode" value="{{ old('refercode') }}" maxlength="50" class="form-control @error('refercode') is-invalid @enderror" placeholder="Ex.: AMIGO2025">
              @error('refercode')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
          </div>

          <div class="form-check mt-3">
            <input class="form-check-input" type="checkbox" value="1" id="terms" required>
            <label class="form-check-label" for="terms">Concordo com os termos e políticas do servidor.</label>
          </div>

          <div class="d-flex gap-2 mt-3">
            <button class="btn btn-primary" type="submit">Criar Conta</button>
            <a class="btn btn-outline-secondary" href="{{ route('player.login') }}">Já tenho conta</a>
          </div>
        </form>
      </div>
    </section>
  </div>

  <script>
    (function(){
      const pass = document.getElementById('regPass');
      const meter = document.getElementById('passMeter');
      if(!pass || !meter) return;
      function score(p){
        if(!p) return 0;
        let s=0; if(p.length>=6)s+=20; if(p.length>=10)s+=15; if(p.length>=14)s+=10;
        if(/[a-z]/.test(p))s+=15; if(/[A-Z]/.test(p))s+=15; if(/[0-9]/.test(p))s+=15; if(/[^A-Za-z0-9]/.test(p))s+=20;
        return Math.min(s,100);
      }
      function update(){ meter.style.width = score(pass.value)+'%'; }
      pass.addEventListener('input', update); update();
    })();
  </script>
@endsection
