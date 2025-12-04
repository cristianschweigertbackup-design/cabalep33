@extends('layouts.admin')

@section('content')
  <div class="stack" style="max-width:900px">
    <h1>{{ $slide->exists ? 'Editar Slide' : 'Adicionar Slide' }}</h1>
    @if (session('status'))
      <div class="card">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
      <div class="card" style="border-color:#a33;color:#fbb;">
        <ul style="margin:0; padding-left:18px;">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" enctype="multipart/form-data" action="{{ $slide->exists ? route('admin.slides.update',$slide->id) : route('admin.slides.store') }}" class="stack">
      @csrf
      @if($slide->exists) @method('PUT') @endif

      <label>Título
        <input type="text" name="title" value="{{ old('title',$slide->title) }}" style="width:100%;padding:10px;border-radius:8px;border:1px solid var(--border);background:var(--bg);color:var(--text)">
      </label>

      <div class="row">
        <label>Ativo
          <select name="is_active" style="width:100%;padding:10px;border-radius:8px;border:1px solid var(--border);background:var(--bg);color:var(--text)">
            <option value="1" {{ old('is_active',$slide->is_active ?? 1) ? 'selected':'' }}>Sim</option>
            <option value="0" {{ !old('is_active',$slide->is_active ?? 1) ? 'selected':'' }}>Não</option>
          </select>
        </label>
        <label>Ordem
          <input type="number" name="sort_order" value="{{ old('sort_order',$slide->sort_order ?? 0) }}" style="width:100%;padding:10px;border-radius:8px;border:1px solid var(--border);background:var(--bg);color:var(--text)">
        </label>
      </div>

      <label>Imagem {{ $slide->exists ? '(enviar para substituir)' : '' }}
        <input type="file" name="image" accept="image/*" {{ $slide->exists ? '' : 'required' }}>
      </label>
      @if($slide->image)
        <img src="{{ asset($slide->image) }}" class="thumb" alt="Pré-visualização" style="max-width:600px">
      @endif

      <div style="display:flex; gap:10px; flex-wrap:wrap">
        <button class="btn btn-primary" type="submit">Salvar</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.slides.index') }}">Voltar</a>
      </div>
    </form>
  </div>
@endsection
