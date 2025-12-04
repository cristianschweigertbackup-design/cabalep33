@extends('layouts.app')

@section('title', 'Historico de Doacoes')

@section('content')
  @php
    $collection = $orders instanceof \Illuminate\Pagination\LengthAwarePaginator
      ? $orders->getCollection()
      : collect($orders);
    $totalOrders = $orders->total();
    $pendingCount = $collection->where('status', 'pending')->count();
    $paidCount = $collection->where('status', 'paid')->count();
  @endphp

  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
  <style>
    .history-hero { border-radius:24px; border:1px solid rgba(255,180,50,.18); background:linear-gradient(120deg,rgba(255,138,76,.25),rgba(19,12,8,.95)); padding:28px; margin-bottom:22px; box-shadow:0 30px 60px rgba(0,0,0,.65); color:#fff5e6; display:flex; flex-wrap:wrap; gap:18px; justify-content:space-between; }
    .history-hero h1 { margin:0 0 8px; font-size:2rem; }
    .history-hero p { margin:0; max-width:520px; color:rgba(255,245,230,.78); }
    .history-hero .hero-badge { text-transform:uppercase; letter-spacing:.32em; font-size:.68rem; color:#ffcf91; }
    .history-hero .hero-stats { display:flex; gap:14px; flex-wrap:wrap; }
    .history-hero .hero-card { min-width:160px; border-radius:18px; padding:14px 18px; background:rgba(255,180,50,.08); border:1px solid rgba(255,180,50,.25); text-transform:uppercase; letter-spacing:.22em; font-size:.62rem; color:#ffe1b0; }
    .history-hero .hero-card strong { display:block; margin-top:6px; font-size:1.2rem; letter-spacing:.04em; color:#fff7d4; }

    .history-container { display:grid; grid-template-columns:minmax(0,1fr) 320px; gap:20px; }
    @media (max-width:1050px) { .history-container { grid-template-columns:1fr; } }

    .history-list { display:flex; flex-direction:column; gap:12px; }
    .history-item { border-radius:16px; border:1px solid rgba(255,180,50,.12); background:rgba(13,9,6,.96); padding:14px 18px; box-shadow:0 18px 35px rgba(5,3,1,.75); color:#fff4e3; display:flex; flex-direction:column; gap:6px; }
    .history-line { display:flex; align-items:center; width:100%; }
    .history-line-top { justify-content:space-between; gap:12px; flex-wrap:wrap; row-gap:6px; }
    .history-line-top-left { display:flex; align-items:center; gap:12px; flex-wrap:wrap; }
    .history-line-top-right { display:flex; align-items:center; gap:12px; flex-wrap:wrap; justify-content:flex-end; }
    .history-line-bottom { font-size:.72rem; color:#d9c8b4; letter-spacing:.05em; display:flex; align-items:center; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; gap:0; }
    .history-line-bottom span { display:flex; align-items:center; }
    .history-line-bottom span:not(:first-child)::before { content:"\2022"; margin:0 8px; color:rgba(255,210,160,.35); }
    .history-code { text-transform:uppercase; letter-spacing:.25em; font-size:.6rem; color:#ffb452; }
    .history-package { font-size:.9rem; font-weight:600; color:#ffe3b8; text-transform:uppercase; letter-spacing:.18em; }
    .history-amount { font-weight:700; font-size:.95rem; color:#ffd88a; letter-spacing:.08em; }
    .history-status { padding:4px 10px; border-radius:999px; text-transform:uppercase; letter-spacing:.18em; font-size:.58rem; border:1px solid transparent; background:rgba(255,180,50,.2); color:#ffd699; }
    .history-status.status-warning { background:rgba(74,131,255,.22); color:#9fc2ff; border-color:rgba(74,131,255,.5); }
    .history-status.status-info { background:rgba(255,180,50,.18); color:#ffcf73; border-color:rgba(255,180,50,.4); }
    .history-status.status-success { background:rgba(16,185,129,.18); color:#6ee7b7; border-color:rgba(16,185,129,.45); }
    .history-status.status-danger { background:rgba(248,113,113,.2); color:#fecaca; border-color:rgba(248,113,113,.45); }

    .history-link { border-radius:10px; padding:6px 18px; border:1px solid rgba(237,96,58,.65); background:linear-gradient(120deg,#ff8a3c,#de3e1f); color:#fff8ef; text-decoration:none; text-transform:uppercase; letter-spacing:.16em; font-size:.64rem; font-weight:700; text-shadow:0 1px 2px rgba(0,0,0,.4); transition:box-shadow .25s ease, border-color .25s ease; }
    .history-link:hover { background:linear-gradient(120deg,#ff9c55,#f14d2b); color:#fff; border-color:rgba(255,210,150,.9); box-shadow:0 0 14px rgba(255,172,120,.55); }

    .history-empty { text-align:center; padding:32px; border-radius:20px; border:1px dashed rgba(255,180,50,.35); background:rgba(13,9,6,.94); color:#ffe3c2; }

    .history-aside { border-radius:20px; border:1px solid rgba(255,180,50,.2); background:linear-gradient(180deg,rgba(20,12,8,.96),rgba(15,9,6,.94)); padding:22px; box-shadow:0 20px 40px rgba(0,0,0,.45); display:grid; gap:16px; position:sticky; top:110px; }
    .aside-title { text-transform:uppercase; letter-spacing:.3em; font-size:.7rem; color:#ffce83; }
    .aside-links { display:grid; gap:10px; }
    .aside-links a { display:flex; align-items:center; gap:12px; padding:12px 14px; border-radius:14px; border:1px solid rgba(255,180,50,.24); background:rgba(255,138,76,.08); color:#ffe9cf; text-decoration:none; letter-spacing:.15em; font-size:.7rem; text-transform:uppercase; transition:box-shadow .25s ease, border-color .25s ease; }
    .aside-links a i { font-size:1rem; color:#ffb347; }
    .aside-links a:hover { border-color:rgba(255,219,170,.9); box-shadow:0 0 14px rgba(255,200,140,.45); color:#fff7ea; }
    .aside-note { border-radius:14px; border:1px dashed rgba(255,180,50,.28); padding:14px; font-size:.76rem; color:#ffe8ce; }
  </style>

  <div class="history-hero">
    <div>
      <span class="hero-badge">meu historico</span>
      <h1>Historico de Doacoes</h1>
      <p>Acompanhe seus pagamentos concluidos, pendentes e creditos ja liberados. Tudo centralizado em uma linha do tempo.</p>
    </div>
    <div class="hero-stats">
      <div class="hero-card">Total pedidos<strong>{{ $totalOrders }}</strong></div>
      <div class="hero-card">Em andamento<strong>{{ $pendingCount }}</strong></div>
      <div class="hero-card">Concluidos<strong>{{ $paidCount }}</strong></div>
    </div>
  </div>

  <div class="history-container">
    <section class="history-list">
      @forelse($orders as $order)
        @php
          $statusKey = $order->status;
          $statusLabel = $statusLabels[$statusKey] ?? ucfirst(str_replace('_',' ',$statusKey));
          $statusClass = $statusClasses[$statusKey] ?? 'status-info';
        @endphp
        <article class="history-item">
          <div class="history-line history-line-top">
            <div class="history-line-top-left">
              <span class="history-code">{{ $order->order_code }}</span>
              <span class="history-package">{{ $order->package->name ?? '-' }}</span>
            </div>
            <div class="history-line-top-right">
              <span class="history-amount">{{ strtoupper($order->currency) }} {{ number_format($order->amount,2,',','.') }}</span>
              <span class="history-status {{ $statusClass }}">{{ $statusLabel }}</span>
              <a class="history-link" href="{{ route('donations.orders.show', $order->order_code) }}">Ver detalhes</a>
            </div>
          </div>
          <div class="history-line history-line-bottom">
            <span>E-coin {{ number_format($order->ecoin) }}</span>
            <span>Gerado {{ $order->created_at?->format('d/m/Y H:i') ?? '-' }}</span>
            @if($order->paid_at)
              <span>Pago {{ $order->paid_at->format('d/m/Y H:i') }}</span>
            @endif
            @if($order->credited_at)
              <span>Creditado {{ $order->credited_at->format('d/m/Y H:i') }}</span>
            @endif
          </div>
        </article>
      @empty
        <div class="history-empty">Nenhuma doacao foi encontrada. Assim que um pagamento for concluido, ele aparecera aqui.</div>
      @endforelse

      @if ($orders->hasPages())
        <div style="display:flex;justify-content:center;margin-top:12px;">
          {{ $orders->links() }}
        </div>
      @endif
    </section>

    <aside class="history-aside">
      <div>
        <div class="aside-title">Acesso rapido</div>
        <div class="aside-links">
          <a href="{{ route('donations.index') }}"><i class="fa fa-shopping-bag"></i>Ver pacotes</a>
          <a href="{{ route('donations.index') }}"><i class="fa fa-plus-circle"></i>Nova doacao</a>
          <a href="{{ route('donations.orders.history') }}"><i class="fa fa-refresh"></i>Atualizar historico</a>
        </div>
      </div>
      <div class="aside-note">
        Pagamentos por boleto ou Pix podem levar alguns minutos para confirmacao. Assim que o status mudar para concluido, os e-coin sao liberados automaticamente.
      </div>
    </aside>
  </div>
@endsection




