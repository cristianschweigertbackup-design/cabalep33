@extends('layouts.admin')

@section('content')

  <div class="stack">

    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
      <div>
        <p class="meta" style="margin:0 0 4px;letter-spacing:.2em;text-transform:uppercase">Loja</p>
        <h1 style="margin:0">Categorias da loja</h1>
      </div>
      <a class="btn btn-primary" href="{{ route('admin.store-categories.create') }}">Nova categoria</a>
    </div>

    @if(session('success'))
      <div class="card" style="border-color:#1e7f34;color:#d1fae5;background:rgba(17,94,89,.18)">{{ session('success') }}</div>
    @endif

    <div class="grid">
      @forelse($categories as $category)
        <article class="card" style="display:flex;flex-direction:column;gap:10px">
          <div>
            <div class="meta">{{ $category->slug }}</div>
            <h3 style="margin:6px 0">{{ $category->name }}</h3>
          </div>
          <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:auto">
            <a class="btn btn-outline-light" href="{{ route('admin.store-categories.edit', $category) }}">Editar</a>
            <form method="POST" action="{{ route('admin.store-categories.destroy', $category) }}" onsubmit="return confirm('Remover esta categoria? Os itens existentes manterão a referência integral.')">
              @csrf @method('DELETE')
              <button class="btn btn-danger" type="submit">Excluir</button>
            </form>
          </div>
        </article>
      @empty
        <p class="meta">Nenhuma categoria cadastrada ainda.</p>
      @endforelse
    </div>

    {{ $categories->links() }}

  </div>

@endsection
