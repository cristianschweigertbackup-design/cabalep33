@extends('layouts.admin')

@section('content')
  <div class="stack" style="max-width:640px">
    <h1>{{ $category->exists ? 'Editar' : 'Nova' }} categoria</h1>

    @if(session('success'))
      <div class="card" style="border-color:#1e7f34;color:#d1fae5;background:rgba(17,94,89,.18)">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
      <div class="card" style="border-color:#b91c1c;color:#fecaca;background:rgba(185,28,28,.15)">
        <ul style="margin:0;padding-left:18px">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="{{ $category->exists ? route('admin.news-categories.update', $category) : route('admin.news-categories.store') }}" class="stack">
      @csrf
      @if($category->exists) @method('PUT') @endif

      <label>Nome da categoria
        <input type="text" name="name" value="{{ old('name', $category->name) }}" required maxlength="80" style="width:100%;padding:10px;border-radius:10px;border:1px solid var(--border);background:var(--bg);color:var(--text)">
      </label>
      <p class="meta">Use um nome curto e direto (ex.: Atualizações, Eventos, Comunicados).</p>

      <div style="display:flex;gap:10px;flex-wrap:wrap">
        <button class="btn btn-primary" type="submit">Salvar</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.news-categories.index') }}">Voltar</a>
      </div>
    </form>
  </div>
@endsection
