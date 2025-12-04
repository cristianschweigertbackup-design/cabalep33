@extends('layouts.admin')

@section('content')
  <div class="stack" style="max-width:900px">
    <h1>{{ $post->exists ? 'Editar' : 'Nova' }} notícia</h1>

    @if (session('success'))
      <div class="card" style="border-color:#1e7f34;color:#d1fae5;background:rgba(17,94,89,.18)">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
      <div class="card" style="border-color:#b91c1c;color:#fecaca;background:rgba(185,28,28,.15)">
        <ul style="margin:0;padding-left:18px">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" enctype="multipart/form-data" action="{{ $post->exists ? route('admin.news.update',$post->id) : route('admin.news.store') }}" class="stack">
      @csrf
      @if($post->exists) @method('PUT') @endif

      <label>Título
        <input type="text" name="title" value="{{ old('title',$post->title) }}" required style="width:100%;padding:10px;border-radius:8px;border:1px solid var(--border);background:var(--bg);color:var(--text)">
      </label>

      @if($supportsCategory)
        @php
          $selectedCategoryId = (string)old('category_id', $post->category ? optional($categories->firstWhere('name', $post->category))->id : '');
        @endphp
        <label>Categoria
          <select name="category_id" style="width:100%;padding:12px;border-radius:10px;border:1px solid var(--border);background:var(--bg);color:var(--text)">
            <option value="">Sem categoria</option>
            @forelse($categories as $category)
              <option value="{{ $category->id }}" {{ $selectedCategoryId === (string)$category->id ? 'selected' : '' }}>
                {{ $category->name }}
              </option>
            @empty
              <option value="" disabled>Nenhuma categoria cadastrada</option>
            @endforelse
          </select>
        </label>
        <p class="meta">
          Gerencie as categorias em
          <a href="{{ route('admin.news-categories.index') }}" style="text-decoration:underline">Conteúdo -> Categorias</a>.
        </p>
      @endif

      <label>Resumo
        <textarea name="excerpt" rows="2" style="width:100%;padding:10px;border-radius:8px;border:1px solid var(--border);background:var(--bg);color:var(--text)">{{ old('excerpt',$post->excerpt) }}</textarea>
      </label>

      <label>Conteúdo
        <textarea name="content" rows="8" style="width:100%;padding:10px;border-radius:8px;border:1px solid var(--border);background:var(--bg);color:var(--text)">{{ old('content',$post->content) }}</textarea>
      </label>

      <div class="row">
        <label>Status
          <select name="status" style="width:100%;padding:10px;border-radius:8px;border:1px solid var(--border);background:var(--bg);color:var(--text)">
            @foreach(['draft'=>'Rascunho','published'=>'Publicado'] as $k=>$v)
              <option value="{{ $k }}" {{ old('status',$post->status ?? 'published')===$k?'selected':'' }}>{{ $v }}</option>
            @endforeach
          </select>
        </label>
        <label>Publicado em
          <input type="datetime-local" name="published_at" value="{{ old('published_at', optional($post->published_at)->format('Y-m-d\\TH:i')) }}" style="width:100%;padding:10px;border-radius:8px;border:1px solid var(--border);background:var(--bg);color:var(--text)">
        </label>
      </div>

      <label>Imagem (opcional)
        <input type="file" name="image" accept="image/*">
      </label>
      @if($post->image)
        <img src="{{ asset($post->image) }}" alt="Pré-visualização" class="thumb" style="max-width:400px">
      @endif

      <div style="display:flex; gap:10px; flex-wrap:wrap">
        <button class="btn btn-primary" type="submit">Salvar</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.news.index') }}">Voltar</a>
      </div>
    </form>
  </div>
@endsection
