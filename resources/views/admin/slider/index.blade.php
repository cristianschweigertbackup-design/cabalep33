@extends('layouts.admin')

@section('content')
  <div class="stack">
    <div style="display:flex;justify-content:space-between;align-items:center">
      <h1>Slides do Herói</h1>
      <a class="btn btn-primary" href="{{ route('admin.slides.create') }}">Adicionar Slide</a>
    </div>
    @if (session('status'))
      <div class="card">{{ session('status') }}</div>
    @endif
    <div class="grid">
      @forelse($slides as $s)
        <article class="card">
          <div class="meta">{{ $s->is_active ? 'Ativo' : 'Inativo' }} - Ordem: {{ $s->sort_order }}</div>
          @if($s->image)
            <img class="thumb" src="{{ asset($s->image) }}" alt="Slide">
          @endif
          @if($s->title)
            <h3 style="margin:8px 0 0">{{ $s->title }}</h3>
          @endif
          <div style="display:flex; gap:8px; flex-wrap:wrap; margin-top:10px">
            <a class="btn btn-outline-light" href="{{ route('admin.slides.edit', $s->id) }}">Editar</a>
            <form method="POST" action="{{ route('admin.slides.toggle', $s->id) }}">
              @csrf
              <button class="btn {{ $s->is_active ? 'btn-warning' : 'btn-outline-warning' }}" type="submit">{{ $s->is_active ? 'Desativar' : 'Ativar' }}</button>
            </form>
            <form method="POST" action="{{ route('admin.slides.destroy', $s->id) }}" onsubmit="return confirm('Excluir este slide?')">
              @csrf @method('DELETE')
              <button class="btn btn-danger" type="submit">Excluir</button>
            </form>
          </div>
        </article>
      @empty
        <p class="meta">Nenhum slide cadastrado.</p>
      @endforelse
    </div>
    {{ $slides->links() }}
  </div>
@endsection
