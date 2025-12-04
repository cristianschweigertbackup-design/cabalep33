@extends('layouts.admin')

@section('content')
  <div class="stack">
    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
      <h1 style="margin:0">Notícias</h1>
      <div style="display:flex;gap:8px;flex-wrap:wrap">
        <a class="btn btn-outline-light" href="{{ route('admin.news-categories.index') }}">Categorias</a>
        <a class="btn btn-primary" href="{{ route('admin.news.create') }}">Nova notícia</a>
      </div>
    </div>

    @if (session('success'))
      <div class="card" style="border-color:#1e7f34;color:#d1fae5;background:rgba(17,94,89,.18)">{{ session('success') }}</div>
    @endif

    <div class="grid">
      @forelse($news as $item)
        <article class="card">
          @if($item->image)
            <img class="thumb" src="{{ asset($item->image) }}" alt="{{ $item->title }}">
          @endif
          <div class="meta">
            {{ ($item->published_at ?? $item->created_at)?->format('d/m/Y') }}
             - {{ $item->status === 'published' ? 'Publicado' : 'Rascunho' }}
            @if($item->category)
              - {{ $item->category }}
            @endif
          </div>
          <h3 style="margin:6px 0">{{ $item->title }}</h3>
          <div style="display:flex; gap:8px; flex-wrap:wrap">
            <a class="btn btn-outline-light" href="{{ route('admin.news.edit', $item->id) }}">Editar</a>
            <form method="POST" action="{{ route('admin.news.destroy', $item->id) }}" onsubmit="return confirm('Remover esta notícia?')">
              @csrf @method('DELETE')
              <button class="btn btn-danger" type="submit">Excluir</button>
            </form>
          </div>
        </article>
      @empty
        <p class="meta">Nenhuma notícia ainda.</p>
      @endforelse
    </div>

    {{ $news->links() }}
  </div>
@endsection
