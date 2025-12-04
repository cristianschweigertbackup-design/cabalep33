@extends('layouts.admin')

@section('content')

  <div class="stack">

    <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
      <div>
        <p class="meta" style="margin:0 0 4px;letter-spacing:.2em;text-transform:uppercase">Loja</p>
        <h1 style="margin:0">Itens da loja</h1>
      </div>
      <a class="btn btn-primary" href="{{ route('admin.store-items.create') }}">Novo item</a>
    </div>

    @if(session('success'))
      <div class="card" style="border-color:#1e7f34;color:#d1fae5;background:rgba(17,94,89,.18)">{{ session('success') }}</div>
    @endif

    <div class="grid">
      @forelse($items as $item)
        @php
          $slots = collect($item->force_slots);
        @endphp
        <article class="card" style="display:flex;flex-direction:column;gap:10px">
          <div style="display:flex;justify-content:space-between;gap:10px;align-items:flex-start;flex-wrap:wrap">
            <div>
              <div class="meta">#{{ $item->id }}</div>
              <h3 style="margin:6px 0">{{ $item->name }}</h3>
              <div class="meta">{{ $item->category->name ?? 'Sem categoria' }}</div>
            </div>
            <div style="text-align:right">
              <div class="meta">Preço</div>
              <strong>{{ number_format($item->price, 0, ',', '.') }} eCoins</strong>
            </div>
          </div>

          @if($slots->isNotEmpty())
            <div style="display:flex;gap:6px;flex-wrap:wrap;align-items:center">
              <span class="chip">Slots</span>
              @foreach($slots as $slot)
                <span class="chip">{{ $slot }}</span>
              @endforeach
            </div>
          @endif

          <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:auto">
            <a class="btn btn-outline-light" href="{{ route('admin.store-items.edit', $item) }}">Editar</a>
            <form method="POST" action="{{ route('admin.store-items.destroy', $item) }}" onsubmit="return confirm('Remover este item da loja?')">
              @csrf @method('DELETE')
              <button class="btn btn-danger" type="submit">Excluir</button>
            </form>
          </div>
        </article>
      @empty
        <p class="meta">Nenhum item cadastrado ainda.</p>
      @endforelse
    </div>

    {{ $items->links() }}

  </div>

@endsection
