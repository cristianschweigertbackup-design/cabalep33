@extends('layouts.admin')

@section('content')
  @php
    $title = $mode === 'edit' ? 'Editar pacote' : 'Novo pacote';
  @endphp

  <div class="stack" style="max-width:860px">
    <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; flex-wrap:wrap">
      <div>
        <h1 style="margin:0">{{ $title }}</h1>
        <p style="margin:4px 0 0; color:rgba(190,196,230,.7)">Configure como o pacote aparecera na pagina de doacoes.</p>
      </div>
      <a class="btn btn-outline-secondary" href="{{ route('admin.donation-packages.index') }}">Voltar</a>
    </div>

    @if ($errors->any())
      <div class="card" style="border-color:#b91c1c;color:#fecaca;background:rgba(185,28,28,.15)">
        <ul style="margin:0;padding-left:18px">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" enctype="multipart/form-data" action="{{ $mode === 'edit' ? route('admin.donation-packages.update', $package) : route('admin.donation-packages.store') }}" class="stack" style="gap:18px">
      @csrf
      @if ($mode === 'edit')
        @method('PUT')
      @endif

      <div class="row" style="display:grid; gap:18px; grid-template-columns: repeat(auto-fit, minmax(240px,1fr))">
        <label class="stack">
          <span style="text-transform:uppercase;font-size:.7rem;letter-spacing:.16em;color:rgba(190,196,230,.7)">Nome</span>
          <input type="text" name="name" value="{{ old('name', $package->name) }}" required style="padding:12px;border-radius:12px;border:1px solid var(--border);background:var(--bg);color:var(--text)">
        </label>
        <label class="stack">
          <span style="text-transform:uppercase;font-size:.7rem;letter-spacing:.16em;color:rgba(190,196,230,.7)">Slug (opcional)</span>
          <input type="text" name="slug" value="{{ old('slug', $package->slug) }}" placeholder="gerado automaticamente" style="padding:12px;border-radius:12px;border:1px solid var(--border);background:var(--bg);color:var(--text)">
        </label>
      </div>

      <div class="row" style="display:grid; gap:18px; grid-template-columns: repeat(auto-fit, minmax(200px,1fr))">
        <label class="stack">
          <span style="text-transform:uppercase;font-size:.7rem;letter-spacing:.16em;color:rgba(190,196,230,.7)">Itens</span>
          <input type="number" min="1" name="items_count" value="{{ old('items_count', $package->items_count ?: 1) }}" required style="padding:12px;border-radius:12px;border:1px solid var(--border);background:var(--bg);color:var(--text)">
        </label>
        <label class="stack">
          <span style="text-transform:uppercase;font-size:.7rem;letter-spacing:.16em;color:rgba(190,196,230,.7)">Estoque</span>
          <input type="number" min="0" name="stock" value="{{ old('stock', $package->stock) }}" placeholder="deixe vazio para ilimitado" style="padding:12px;border-radius:12px;border:1px solid var(--border);background:var(--bg);color:var(--text)">
        </label>
        <label class="stack">
          <span style="text-transform:uppercase;font-size:.7rem;letter-spacing:.16em;color:rgba(190,196,230,.7)">Preco</span>
          <input type="number" min="0" step="0.01" name="price" value="{{ old('price', $package->price) }}" required style="padding:12px;border-radius:12px;border:1px solid var(--border);background:var(--bg);color:var(--text)">
        </label>
        <label class="stack">
          <span style="text-transform:uppercase;font-size:.7rem;letter-spacing:.16em;color:rgba(190,196,230,.7)">E-coin</span>
          <input type="number" min="0" name="ecoin" value="{{ old('ecoin', $package->ecoin) }}" required style="padding:12px;border-radius:12px;border:1px solid var(--border);background:var(--bg);color:var(--text)">
        </label>
        <label class="stack">
          <span style="text-transform:uppercase;font-size:.7rem;letter-spacing:.16em;color:rgba(190,196,230,.7)">Moeda</span>
          <input type="text" name="currency" value="{{ old('currency', $package->currency ?: 'BRL') }}" maxlength="8" style="padding:12px;border-radius:12px;border:1px solid var(--border);background:var(--bg);color:var(--text)">
        </label>
      </div>

      <div class="row" style="display:grid; gap:18px; grid-template-columns: repeat(auto-fit, minmax(220px,1fr))">
        <label class="stack">
          <span style="text-transform:uppercase;font-size:.7rem;letter-spacing:.16em;color:rgba(190,196,230,.7)">Rotulo de destaque</span>
          <input type="text" name="highlight_label" value="{{ old('highlight_label', $package->highlight_label) }}" placeholder="Ex: Mais vendido" style="padding:12px;border-radius:12px;border:1px solid var(--border);background:var(--bg);color:var(--text)">
        </label>
        <label class="stack">
          <span style="text-transform:uppercase;font-size:.7rem;letter-spacing:.16em;color:rgba(190,196,230,.7)">Texto do botao</span>
          <input type="text" name="button_label" value="{{ old('button_label', $package->button_label) }}" placeholder="Finalizar compra" style="padding:12px;border-radius:12px;border:1px solid var(--border);background:var(--bg);color:var(--text)">
        </label>
        <label class="stack">
          <span style="text-transform:uppercase;font-size:.7rem;letter-spacing:.16em;color:rgba(190,196,230,.7)">Ordem</span>
          <input type="number" min="0" name="sort_order" value="{{ old('sort_order', $package->sort_order ?? 0) }}" style="padding:12px;border-radius:12px;border:1px solid var(--border);background:var(--bg);color:var(--text)">
        </label>
      </div>

      <label class="stack">
        <span style="text-transform:uppercase;font-size:.7rem;letter-spacing:.16em;color:rgba(190,196,230,.7)">Descricao</span>
        <textarea name="description" rows="4" style="padding:12px;border-radius:12px;border:1px solid var(--border);background:var(--bg);color:var(--text)">{{ old('description', $package->description) }}</textarea>
      </label>

      <div style="display:flex; gap:24px; flex-wrap:wrap; align-items:center">
        <label style="display:flex; align-items:center; gap:10px">
          <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $package->is_featured) ? 'checked' : '' }}>
          <span>Destaque (aparece com badge)</span>
        </label>
        <label style="display:flex; align-items:center; gap:10px">
          <input type="checkbox" name="is_active" value="1" {{ old('is_active', $package->is_active ?? true) ? 'checked' : '' }}>
          <span>Ativo na vitrine</span>
        </label>
      </div>

      <label class="stack">
        <span style="text-transform:uppercase;font-size:.7rem;letter-spacing:.16em;color:rgba(190,196,230,.7)">Imagem</span>
        <input type="file" name="image" accept="image/*">
        <span style="font-size:.75rem; color:rgba(190,196,230,.6)">Sugestao: 600x400px. A imagem aparece como arte principal do pacote.</span>
      </label>

      @if ($package->image_path)
        <div style="display:flex; gap:16px; align-items:flex-start">
          <img src="{{ asset($package->image_path) }}" alt="Imagem atual" style="max-width:280px;border-radius:16px;border:1px solid rgba(110,120,190,.35)">
          <div style="font-size:.78rem; color:rgba(190,196,230,.72)">
            Imagem atual exibida aos jogadores.
          </div>
        </div>
      @endif

      <div style="display:flex; gap:12px; flex-wrap:wrap">
        <button class="btn btn-primary" type="submit">Salvar pacote</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.donation-packages.index') }}">Cancelar</a>
      </div>
    </form>
  </div>
@endsection
