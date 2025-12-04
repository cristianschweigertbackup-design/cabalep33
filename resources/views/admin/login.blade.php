@extends('layouts.admin')

@section('content')
  <h1>Login Admin</h1>
  @if ($errors->any())
    <div class="card" style="border-color:#a33;color:#fbb;">
      <ul style="margin:0; padding-left:18px;">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif
  <form method="POST" action="{{ route('admin.login.submit') }}" class="stack" style="max-width:420px">
    @csrf
    <label>Email
      <input type="email" name="email" value="{{ old('email') }}" required style="width:100%;padding:10px;border-radius:8px;border:1px solid #22243a;background:#0e0f14;color:#e7e7ed">
    </label>
    <label>Senha
      <input type="password" name="password" required style="width:100%;padding:10px;border-radius:8px;border:1px solid #22243a;background:#0e0f14;color:#e7e7ed">
    </label>
    <label style="display:flex;align-items:center;gap:8px">
      <input type="checkbox" name="remember" value="1"> Lembrar
    </label>
    <button class="btn btn-primary" type="submit">Entrar</button>
  </form>
@endsection
