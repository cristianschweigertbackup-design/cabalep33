@extends('layouts.admin')

@section('content')
  <div class="stack" style="max-width: 900px; margin: 0 auto;">

    <div>
      <p class="meta" style="margin:0 0 4px;letter-spacing:.2em;text-transform:uppercase">Loja</p>
      <h1 style="margin:0">{{ $item->exists ? 'Editar item' : 'Novo item' }}</h1>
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

    <form method="POST" action="{{ $item->exists ? route('admin.store-items.update', $item) : route('admin.store-items.store') }}" class="card" style="display:grid;gap:14px">
      @csrf
      @if($item->exists)
        @method('PUT')
      @endif

      <div class="two-col">
        <label>
          <span class="meta">ID</span>
          <input class="form-control" type="number" name="id" value="{{ old('id', $item->id) }}" min="1" required>
        </label>
        <label>
          <span class="meta">Nome</span>
          <input class="form-control" type="text" name="name" value="{{ old('name', $item->name) }}" required>
        </label>
      </div>

      <div class="two-col">
        <label>
          <span class="meta">Categoria</span>
          <select class="form-control" name="category_id">
            <option value="">Sem categoria</option>
            @foreach($categories as $category)
              <option value="{{ $category->id }}" @selected(old('category_id', $item->category_id) == $category->id)>{{ $category->name }}</option>
            @endforeach
          </select>
        </label>
        <label>
          <span class="meta">Preço (eCoins)</span>
          <input class="form-control" type="number" name="price" min="0" value="{{ old('price', $item->price ?? 0) }}" required>
        </label>
      </div>

      <div class="two-col">
        <label>
          <span class="meta">Item IDX</span>
          <input class="form-control" type="number" name="item_idx" min="0" value="{{ old('item_idx', $item->item_idx) }}">
        </label>
        <label>
          <span class="meta">Item OPT</span>
          <input class="form-control" type="number" name="item_opt" min="0" value="{{ old('item_opt', $item->item_opt) }}">
        </label>
      </div>

      <div class="two-col">
        <label>
          <span class="meta">Bound IDX</span>
          <input class="form-control" type="number" name="bound_idx" min="0" value="{{ old('bound_idx', $item->bound_idx) }}">
        </label>
        <label>
          <span class="meta">Duration IDX</span>
          <input class="form-control" type="number" name="duration_idx" min="0" value="{{ old('duration_idx', $item->duration_idx) }}">
        </label>
      </div>

      <div class="two-col">
        <label>
          <span class="meta">Servidor IDX</span>
          <input class="form-control" type="number" name="server_idx" min="1" value="{{ old('server_idx', $item->server_idx ?? config('store.default_server_idx', 1)) }}">
        </label>
        <label>
          <span class="meta">Máximo por pedido</span>
          <input class="form-control" type="number" name="max_per_order" min="1" value="{{ old('max_per_order', $item->max_per_order) }}">
        </label>
      </div>

      <div class="two-col">
        <label>
          <span class="meta">Máximo por jogador</span>
          <input class="form-control" type="number" name="max_per_player" min="1" value="{{ old('max_per_player', $item->max_per_player) }}">
        </label>
        <label>
          <span class="meta">Imagem (URL ou caminho)</span>
          <input class="form-control" type="text" name="image_path" value="{{ old('image_path', $item->image_path) }}">
        </label>
      </div>

      <label>
        <span class="meta">Resumo</span>
        <input class="form-control" type="text" name="summary" value="{{ old('summary', $item->summary) }}" maxlength="255">
      </label>

      <label>
        <span class="meta">Descrição</span>
        <textarea class="form-control" name="description" rows="4">{{ old('description', $item->description) }}</textarea>
      </label>

      <label>
        <span class="meta">Slots (índices do sprite forces.png separados por vírgula)</span>
        <input class="form-control" type="text" name="force_slots" value="{{ old('force_slots', implode('; ', $item->force_slots ?? [])) }}" placeholder="Ex: -155px -55px; -215px -55px">
        <small class="meta">O sprite está em <code>public/images/icons/forces.png</code>. Cada coordenada corresponde ao <code>background-position</code> (x y) do ícone.</small>
      </label>

      <label style="display:flex;align-items:center;gap:8px">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->is_active ?? true))>
        <span>Item ativo</span>
      </label>

      <div style="display:flex;gap:10px;flex-wrap:wrap">
        <a class="btn btn-outline-light" href="{{ route('admin.store-items.index') }}">Voltar</a>
        <button class="btn btn-primary" type="submit">{{ $item->exists ? 'Salvar' : 'Cadastrar' }}</button>
      </div>
    </form>

  </div>
@endsection
