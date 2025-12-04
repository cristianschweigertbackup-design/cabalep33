@extends('layouts.admin')

@section('content')
  <div class="stack" style="max-width: 720px; margin: 0 auto;">
    <div>
      <p class="meta" style="margin:0 0 4px;letter-spacing:.2em;text-transform:uppercase">Loja</p>
      <h1 style="margin:0">{{ $category->exists ? 'Editar categoria' : 'Nova categoria' }}</h1>
    </div>

    @if($errors->any())
      <div class="card" style="border-color:#b91c1c;color:#fecdd3;background:rgba(127,29,29,.12)">
        <ul style="margin:0; padding-left:18px;">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="{{ $category->exists ? route('admin.store-categories.update', $category) : route('admin.store-categories.store') }}" class="card" style="display:grid;gap:14px">
      @csrf
      @if($category->exists)
        @method('PUT')
      @endif

      <label>
        <span class="meta">Nome</span>
        <input class="form-control" type="text" name="name" value="{{ old('name', $category->name) }}" required>
      </label>

      <div style="display:flex;gap:10px;flex-wrap:wrap">
        <a class="btn btn-outline-light" href="{{ route('admin.store-categories.index') }}">Voltar</a>
        <button class="btn btn-primary" type="submit">{{ $category->exists ? 'Atualizar' : 'Criar' }}</button>
      </div>
    </form>
  </div>
@endsection
