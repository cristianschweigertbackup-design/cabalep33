﻿@extends('layouts.app')





@section('title', 'Doações')





@section('content')


  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">


  <style>
    .account-wrap { display:grid; grid-template-columns:280px minmax(0,1fr); gap:22px; }
    @media (max-width:1080px) { .account-wrap { grid-template-columns:1fr; } }
    .account-sidebar { background:linear-gradient(180deg,rgba(20,12,8,.95),rgba(12,7,4,.92)); border:1px solid rgba(255,180,50,.18); border-radius:24px; padding:24px; position:sticky; top:120px; height:fit-content; box-shadow:0 35px 65px rgba(5,3,1,.65); color:#ffedd4; }
    @media (max-width:1080px) { .account-sidebar { position:relative; top:auto; } }
    .account-profile { display:flex; gap:14px; align-items:center; margin-bottom:18px; }
    .account-profile img { width:56px; height:56px; border-radius:16px; border:1px solid rgba(255,180,50,.25); box-shadow:0 0 18px rgba(255,138,76,.35); }
    .account-profile span { text-transform:uppercase; letter-spacing:.24em; font-size:10px; color:rgba(255,207,145,.8); display:block; }
    .account-profile h2 { margin:4px 0 2px; font-size:22px; color:#fff7e6; }
    .account-nav { display:flex; flex-direction:column; gap:6px; margin-bottom:20px; }
    .account-nav-label { text-transform:uppercase; font-size:10px; letter-spacing:.28em; color:#ffce83; margin:18px 0 8px; }
    .account-nav a,
    .account-nav button { display:flex; align-items:center; justify-content:space-between; gap:12px; padding:10px 14px; border-radius:14px; border:1px solid rgba(255,180,50,.2); background:rgba(255,138,76,.08); color:#ffe8cf; text-decoration:none; font-size:13px; letter-spacing:.08em; transition:.25s; cursor:pointer; }
    .account-nav a::after { content:\"\"; width:6px; height:6px; border-radius:50%; background:linear-gradient(120deg,#ffb347,#f97316); box-shadow:0 0 12px rgba(255,179,71,.55); }
    .account-nav button { border:1px solid rgba(255,180,50,.3); background:rgba(255,138,76,.12); }
    .account-nav button::after { content:\"▾\"; font-size:.9rem; color:rgba(255,230,200,.9); transition:transform .2s ease; }
    .account-nav button.active::after { transform:rotate(180deg); }
    .account-nav a:hover, .account-nav a.active,
    .account-nav button:hover, .account-nav button.active { border-color:rgba(255,219,170,.9); background:rgba(255,138,76,.2); color:#fff; box-shadow:0 0 18px rgba(255,195,138,.35); }
    .account-nav-sub { display:none; flex-direction:column; gap:4px; margin:6px 0 12px 16px; }
    .account-nav-sub.is-open { display:flex; }
    .account-nav-item { display:flex; flex-direction:column; gap:6px; width:100%; }
    .account-nav-sub.is-open { display:flex; }
    .account-nav-sub a { border-radius:10px; border:1px dashed rgba(255,180,50,.25); background:rgba(0,0,0,.25); font-size:11px; letter-spacing:.14em; padding:6px 10px; text-transform:uppercase; color:rgba(255,236,211,.85); justify-content:space-between; }
    .account-nav-sub a.active, .account-nav-sub a:hover { border-style:solid; border-color:rgba(255,219,170,.8); color:#fff; background:rgba(255,138,76,.3); }
    .account-nav a,
    .account-nav button { width:100%; text-align:left; appearance:none; }
    .account-nav button { border:1px solid rgba(255,180,50,.3); background:rgba(255,138,76,.12); }
    .account-nav button::after { content:"\25BE"; font-size:.9rem; color:rgba(255,230,200,.9); transition:transform .2s ease; }
    .account-nav button.active::after { transform:rotate(180deg); }
    .account-nav button:hover, .account-nav button.active { border-color:rgba(255,219,170,.9); background:rgba(255,138,76,.2); color:#fff; box-shadow:0 0 18px rgba(255,195,138,.35); }
    .account-nav-item { display:flex; flex-direction:column; gap:6px; width:100%; }
    .account-nav-sub { display:none; flex-direction:column; gap:4px; margin:6px 0 12px 16px; }
    .account-nav-sub.is-open { display:flex; }
    .logout-btn { width:100%; margin-top:18px; background:linear-gradient(120deg,#ff8a3c,#de3e1f); border:none; color:#fff; font-weight:700; letter-spacing:.18em; text-transform:uppercase; padding:12px 16px; border-radius:12px; cursor:pointer; transition:.25s; box-shadow:0 12px 24px rgba(222,62,31,.35); text-align:center; display:inline-block; }
    .logout-btn:hover { filter:brightness(1.05); }
    .account-main { display:flex; flex-direction:column; gap:24px; }


    .donations-hero { position:relative; overflow:hidden; border-radius:24px; border:1px solid rgba(255,180,50,.2); background:linear-gradient(135deg,rgba(255,138,76,.32),rgba(17,10,6,.96)), url('{{ asset('images/bg-fon.jpg') }}') center/cover; padding:32px; box-shadow:0 35px 70px rgba(5,3,1,.6); color:#fff7e6; margin-bottom:26px; }


    .donations-hero::after { content:""; position:absolute; inset:0; background:linear-gradient(120deg,rgba(7,4,2,.75),rgba(12,7,4,.6)); }


    .donations-hero-content { position:relative; z-index:1; display:flex; flex-wrap:wrap; justify-content:space-between; gap:18px; }


    .hero-badge { display:inline-flex; align-items:center; gap:6px; padding:6px 12px; border-radius:999px; border:1px solid rgba(255,180,50,.35); text-transform:uppercase; letter-spacing:.24em; font-size:.65rem; color:#ffcf91; background:rgba(0,0,0,.25); margin-bottom:12px; }


    .donations-hero h1 { margin:0 0 6px; font-size:2rem; color:#fff7e6; }


    .donations-hero p { max-width:520px; margin:0; color:rgba(255,234,209,.82); }


    .donations-hero .hero-buttons { display:flex; gap:12px; flex-wrap:wrap; }


    .donations-hero .hero-buttons a { text-decoration:none; text-transform:uppercase; letter-spacing:.18em; font-size:.8rem; padding:16px 42px 16px 90px; border-radius:14px; border:1px solid rgba(255,195,138,.4); color:#fff7ea; background:rgba(0,0,0,.25); transition:all .3s ease; display:inline-flex; align-items:center; position:relative; font-family:'Lato','Open Sans',sans-serif; font-weight:700; }


    .donations-hero .hero-buttons a:before { font-family:'FontAwesome'; content:"\f290"; position:absolute; left:26px; font-size:1.3rem; }


    .donations-hero .hero-buttons a:after { content:''; position:absolute; inset:0; border-radius:14px; box-shadow:0 18px 32px rgba(0,0,0,.3); z-index:-1; opacity:.8; transition:all .3s; }


    .donations-hero .hero-buttons a.primary { background:linear-gradient(120deg,#d97706,#b45309); border:none; color:#fff7ea; }


    .donations-hero .hero-buttons a.primary:after { background:linear-gradient(120deg,rgba(255,195,138,.35),rgba(222,100,44,.4)); }


    .donations-hero .hero-buttons a.primary:hover { filter:brightness(1.08); }





    .donations-filter { border-radius:24px; border:1px solid rgba(255,180,50,.18); background:rgba(13,9,6,.92); padding:20px; box-shadow:0 24px 48px rgba(5,3,1,.45); margin-bottom:24px; display:grid; gap:18px; color:#ffe8c9; }


    .donations-filter form { display:grid; grid-template-columns:1fr minmax(160px,220px) auto; gap:14px; align-items:end; }


    @media (max-width:900px) { .donations-filter form { grid-template-columns:1fr; } }


    .filter-field { display:grid; gap:6px; }


    .filter-field label { text-transform:uppercase; letter-spacing:.22em; font-size:.68rem; color:#ffcf91; }


    .filter-field input,


    .filter-field select { background:rgba(13,9,6,.85); border:1px solid rgba(255,180,50,.18); border-radius:14px; padding:12px 14px; color:#fff7ea; font-size:.9rem; box-shadow:0 10px 22px rgba(5,3,1,.35); }


    .filter-field input:focus,


    .filter-field select:focus { outline:none; border-color:#ffb347; box-shadow:0 0 0 2px rgba(255,179,71,.28); }


    .filter-submit { display:flex; gap:12px; flex-wrap:wrap; }


    .filter-submit button,


    .filter-submit a { flex:1; min-width:160px; text-transform:uppercase; letter-spacing:.18em; font-weight:700; font-size:.75rem; border-radius:14px; border:none; cursor:pointer; padding:12px 16px; }


    .filter-submit button { background:linear-gradient(120deg,#ffb347,#f97316); color:#1a1103; box-shadow:0 20px 40px rgba(249,115,22,.4); }


    .filter-submit a { text-align:center; text-decoration:none; border:1px solid rgba(255,195,138,.35); color:#ffe8cf; background:rgba(255,195,138,.08); }





    .donations-filter { border-radius:24px; border:1px solid rgba(255,180,50,.18); background:rgba(13,9,6,.95); padding:24px; box-shadow:0 26px 50px rgba(5,3,1,.48); margin-bottom:26px; display:flex; flex-direction:column; gap:16px; }


    .donations-filter form { display:flex; flex-direction:column; gap:18px; }


    .filter-field { flex:1; min-width:220px; display:flex; flex-direction:column; gap:6px; }


    .filter-field label { text-transform:uppercase; letter-spacing:.22em; font-size:.68rem; color:#ffcf91; }


    .filter-input-icon { position:relative; }


    .filter-input-icon i { position:absolute; left:16px; top:50%; transform:translateY(-50%); color:rgba(255,207,145,.7); font-size:.92rem; }


    .filter-input-icon input { padding-left:44px; }


    .filter-field input,


    .filter-field select { width:100%; background:rgba(13,9,6,.9); border:1px solid rgba(255,180,50,.18); border-radius:14px; padding:12px 14px; color:#fff7ea; font-size:.92rem; transition:border-color .2s ease, box-shadow .2s ease; box-shadow:0 10px 24px rgba(5,3,1,.4); }


    .filter-field input:focus,


    .filter-field select:focus { outline:none; border-color:#ffb347; box-shadow:0 0 0 2px rgba(255,179,71,.25); }


    .filter-select { position:relative; }


    .filter-select select { appearance:none; -webkit-appearance:none; -moz-appearance:none; padding-right:44px; background:#050915; }


    .filter-select i { position:absolute; right:16px; top:50%; transform:translateY(-50%); color:rgba(255,255,255,.4); pointer-events:none; }


    .filter-switch { display:flex; align-items:center; gap:12px; padding:12px 16px; border-radius:14px; border:1px solid rgba(255,255,255,.08); background:rgba(255,255,255,.02); min-width:220px; }


    .filter-switch input { display:none; }


    .filter-switch .switch-track { position:relative; width:46px; height:24px; border-radius:999px; background:rgba(255,255,255,.15); transition:background .2s ease; }


    .filter-switch .switch-track::after { content:\"\"; position:absolute; width:20px; height:20px; border-radius:50%; background:#fff; top:2px; left:2px; transition:transform .2s ease; box-shadow:0 4px 10px rgba(0,0,0,.35); }


    .filter-switch input:checked + .switch-track { background:linear-gradient(120deg,#fbbf24,#f97316); }


    .filter-switch input:checked + .switch-track::after { transform:translateX(22px); }


    .filter-switch .switch-label { font-size:.78rem; letter-spacing:.12em; text-transform:uppercase; color:#f6e7d3; display:flex; align-items:center; gap:8px; }


    .filter-switch .switch-label i { color:#fbbf24; }


    .filter-order-group { border-top:1px dashed rgba(255,255,255,.08); padding-top:12px; display:flex; flex-direction:column; gap:12px; }


    .filter-order-label { text-transform:uppercase; letter-spacing:.2em; font-size:.65rem; color:#ffcf91; }


    .order-chips { display:flex; gap:10px; flex-wrap:wrap; }


    .order-chip { position:relative; }


    .order-chip input { display:none; }


    .order-chip span { display:inline-flex; align-items:center; gap:8px; padding:10px 18px; border-radius:999px; border:1px solid rgba(255,180,50,.18); color:#ffe8cf; font-size:.78rem; letter-spacing:.12em; cursor:pointer; transition:all .2s ease; }


    .order-chip span:before { font-family:'FontAwesome'; content:\"\\f0dc\"; font-size:.85rem; color:rgba(255,179,71,.65); }


    .order-chip input:checked + span { border-color:#ffb347; background:rgba(255,179,71,.2); color:#fff; box-shadow:0 10px 20px rgba(255,179,71,.35); }


    .order-chip input:checked + span:before { color:#ffb347; }


    .filter-submit { display:flex; gap:12px; flex-wrap:wrap; }


    .filter-submit button,


    .filter-submit a { flex:1; min-width:160px; text-transform:uppercase; letter-spacing:.18em; font-weight:700; font-size:.75rem; border-radius:14px; border:none; cursor:pointer; padding:12px 16px; }


    .filter-submit button { background:linear-gradient(120deg,#ffb347,#f97316); color:#1a1103; box-shadow:0 20px 40px rgba(249,115,22,.4); }


    .filter-submit a { text-align:center; text-decoration:none; border:1px solid rgba(255,195,138,.35); color:#ffe8cf; background:rgba(255,195,138,.08); }


    @media (max-width:768px) { .filter-switch { width:100%; } }





    .donations-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(260px,1fr)); gap:20px; }


    .donation-card { border-radius:22px; border:1px solid rgba(255,180,50,.18); background:linear-gradient(180deg,rgba(19,12,8,.96),rgba(9,6,4,.95)); box-shadow:0 28px 52px rgba(5,3,1,.55); overflow:hidden; display:flex; flex-direction:column; color:#ffeada; }


    .donation-card figure { margin:0; position:relative; aspect-ratio:5/3; background:#1a120c; }


    .donation-card figure img { width:100%; height:100%; object-fit:cover; display:block; }


    .donation-card .card-badge { position:absolute; top:18px; left:18px; padding:6px 12px; border-radius:999px; background:linear-gradient(120deg,#fbbf24,#f59e0b); color:#1a1103; text-transform:uppercase; letter-spacing:.18em; font-size:.65rem; font-weight:700; }


    .donation-card .placeholder { position:absolute; inset:0; display:grid; place-items:center; color:#fbbf24; font-size:2rem; }


    .donation-body { padding:20px 22px 24px; display:flex; flex-direction:column; gap:12px; }


    .donation-body h3 { margin:0; color:#fff7e6; font-size:1.15rem; letter-spacing:.02em; }


    .donation-body .meta { display:grid; gap:6px; font-size:.82rem; color:#fddcb4; }


    .donation-body .meta span { display:flex; justify-content:space-between; }


    .donation-body .price { font-size:1.1rem; font-weight:700; color:#ffb347; }


    .donation-body p { color:#f4d8b9; margin:0; line-height:1.5; }


    .donation-body .card-actions { display:grid; gap:12px; }


    .donation-body .card-actions a { position:relative; display:flex; align-items:center; justify-content:flex-start; gap:20px; width:100%; padding:16px 48px 16px 92px; border-radius:16px; border:none; text-decoration:none; text-transform:uppercase; letter-spacing:.2em; font-size:.8rem; font-weight:700; background:linear-gradient(120deg,#ff8a3c,#de3e1f); color:#fff7ec; font-family:'Lato','Open Sans',sans-serif; transition:filter .3s ease; cursor:pointer; }


    .donation-body .card-actions a:before { content:"\f291"; font-family:'FontAwesome'; font-size:1.4rem; position:absolute; left:26px; }


    .donation-body .card-actions a:after { content:''; position:absolute; inset:0; border-radius:16px; box-shadow:0 18px 32px rgba(222,62,31,.35); opacity:.85; z-index:-1; transition:all .3s; }


    .donation-body .card-actions a:hover { filter:brightness(1.08); }


    .donation-body .card-actions a.btn-infinity-modal:before { content:"\f09d"; }





    .infinity-modal { position:fixed; inset:0; display:none; align-items:center; justify-content:center; z-index:10000; font-family:'Lato','Open Sans',sans-serif; }


    .infinity-modal.is-open { display:flex; }


    .infinity-modal .modal-backdrop { position:absolute; inset:0; background:rgba(5,7,12,.75); backdrop-filter:blur(3px); }


    .infinity-modal .modal-content { position:relative; width:min(490px,90%); max-height:90vh; overflow-y:auto; background:linear-gradient(145deg,#1a100b,#0c0502); border:1px solid rgba(255,180,50,.25); border-radius:18px; padding:16px 18px 20px; color:#ffeede; z-index:1; display:grid; gap:14px; }


    .infinity-modal header { display:flex; flex-direction:column; gap:4px; padding-right:34px; }


    .infinity-modal header .hero-badge { padding:4px 9px; font-size:.55rem; letter-spacing:.3em; }


    .infinity-modal h2 { margin:0; font-size:1.15rem; letter-spacing:.04em; color:#fff5e3; }


    .infinity-modal .summary-line { font-size:.78rem; color:#fcdcb6; display:flex; gap:6px; flex-wrap:wrap; }


    .infinity-modal form { display:grid; gap:10px; }


    .infinity-modal .form-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:8px; }


    .infinity-modal label { display:flex; flex-direction:column; gap:3px; text-transform:uppercase; letter-spacing:.14em; font-size:.58rem; color:#ffcf91; }


    .infinity-modal input { border-radius:9px; border:1px solid rgba(255,180,50,.24); padding:9px 11px; background:rgba(17,10,6,.9); color:#fff7ea; font-size:.88rem; transition:border-color .2s ease, box-shadow .2s ease; }


    .infinity-modal input:focus { outline:none; border-color:#ffb347; box-shadow:0 0 0 2px rgba(255,179,71,.22); }


    .infinity-modal .modal-actions { display:flex; gap:10px; justify-content:space-between; align-items:center; flex-wrap:nowrap; padding-top:4px; }


    .infinity-modal .btn-cancel,


    .infinity-modal .btn-submit { flex:1; min-width:0; text-align:center; border-radius:9px; padding:9px 18px; text-transform:uppercase; letter-spacing:.18em; font-weight:700; cursor:pointer; border:1px solid rgba(255,195,138,.4); background:rgba(20,12,8,.9); color:#ffe8cf; transition:border-color .2s ease, box-shadow .2s ease; box-shadow:none; }


    .infinity-modal .btn-submit { background:linear-gradient(120deg,#ff8a3c,#de3e1f); border-color:rgba(255,140,80,.55); color:#fff; }


    .infinity-modal .btn-cancel:hover,


    .infinity-modal .btn-submit:hover { box-shadow:0 0 12px rgba(255,195,138,.55); }


    .infinity-modal .close-modal { position:absolute; top:10px; right:10px; width:30px; height:30px; border-radius:999px; border:1px solid rgba(255,195,138,.5); background:rgba(0,0,0,.35); color:#ffefd5; font-size:1rem; line-height:1; display:flex; align-items:center; justify-content:center; cursor:pointer; transition:all .2s ease; }


    .infinity-modal .close-modal:hover { background:rgba(255,195,138,.2); color:#fff; box-shadow:0 0 12px rgba(255,195,138,.6); }


    @media (max-width:520px) {


      .infinity-modal .modal-content { padding:14px 14px 18px; max-height:85vh; }


      .infinity-modal .form-grid { grid-template-columns:1fr; }


    }





    .donations-empty { border-radius:24px; border:1px dashed rgba(255,180,50,.35); padding:38px; text-align:center; color:#ffe4c7; background:rgba(13,9,6,.92); box-shadow:0 24px 45px rgba(5,3,1,.45); }


  </style>

  @php
      $player = session('player');
  @endphp

  <div class="account-wrap">

      @include('partials.account-sidebar', ['sidebarActive' => 'donations', 'playerSidebar' => $player ?? null])

      <div class="account-main">





  <div class="breadcrumbs">


    <a href="{{ route('home') }}">Home</a> <span></span> <strong>Doações</strong>


  </div>





  <section class="donations-hero">


    <div class="donations-hero-content">


      <div>


        <span class="hero-badge">Support the realm</span>


        <h1>Loja de Doações</h1>


        <p>Contribua para o servidor e desbloqueie recompensas exclusivas. Cada pacote ajuda a manter o projeto vivo e traz novidades para a comunidade.</p>


      </div>


        <div class="hero-buttons">


          <a class="primary" href="{{ route('donations.orders.history') }}">Meus pedidos</a>


        </div>


    </div>


  </section>











  @if ($tableMissing)


    <div class="donations-empty">


      A tabela <code>donation_packages</code> ainda não foi criada. Execute as migrações e o seeder para listar os pacotes.


    </div>


  @elseif ($packages->isEmpty())


    <div class="donations-empty">


      Nenhum pacote disponível no momento. Assim que houver novidades, eles aparecerão aqui.


    </div>


  @else


    <section class="donations-grid">


      @foreach ($packages as $package)


        <article class="donation-card">


          <figure>


            @if ($package->badge_label)


              <span class="card-badge">{{ $package->badge_label }}</span>


            @endif


            @if ($package->image_path)


              <img src="{{ asset($package->image_path) }}" alt="Pacote {{ $package->name }}">


            @else


              <div class="placeholder"></div>


            @endif


          </figure>


          <div class="donation-body">


            <h3>{{ $package->name }}</h3>


            <div class="meta">


              <span><strong>Itens</strong> <span>{{ $package->items_count }}</span></span>


              <span><strong>Estoque</strong> <span>{{ $package->stock !== null ? number_format($package->stock) : 'Ilimitado' }}</span></span>


              <span><strong>E-coin</strong> <span>{{ number_format($package->ecoin) }}</span></span>


              <span class="price">{{ strtoupper($package->currency) }} {{ $package->formatted_price }}</span>


            </div>


            @if ($package->description)


              <p>{{ $package->description }}</p>


            @endif


            <div class="card-actions">


              <a href="javascript:void(0)" class="btn-infinity-modal" data-slug="{{ $package->slug }}" data-package-name="{{ $package->name }}" data-package-price="{{ strtoupper($package->currency) }} {{ $package->formatted_price }}" data-ecoin="{{ number_format($package->ecoin) }}">Infinity Pay</a>


            </div>


          </div>


        </article>


      @endforeach


    </section>


  @endif





  @php($player = session('player'))


  @php($infinityFormAction = route('donations.infinity.store', ['slug' => '__SLUG__']))


  <div class="infinity-modal" id="infinity-modal" data-player-name="{{ $player['UserName'] ?? $player['ID'] ?? '' }}" data-player-email="{{ $player['email'] ?? '' }}">


    <div class="modal-backdrop" data-close-modal></div>


    <div class="modal-content">


      <button type="button" class="close-modal" data-close-modal>&times;</button>


      <header>


        <span class="hero-badge" style="letter-spacing:.3em;font-size:.62rem;">Infinity Pay</span>


        <h2>Finalize sua doação</h2>


        <p class="summary-line">


          <strong id="infinity-package-name"></strong>


          <span id="infinity-package-price" style="margin-left:8px;font-weight:600;"></span> 


          <span id="infinity-package-ecoin" style="font-weight:600;"></span> e-coin


        </p>


      </header>


      <form id="infinity-form" method="POST" data-action-template="{{ $infinityFormAction }}">


        @csrf


        <div class="form-grid">


          <label>


            Nome completo


            <input type="text" name="payer_name" required>


          </label>


          <label>


            CPF ou CNPJ


            <input type="text" name="payer_document" placeholder="Somente Números" required>


          </label>


        </div>


        <div class="form-grid">


          <label>


            Telefone


            <input type="text" name="payer_phone" placeholder="DDD + Número">


          </label>


          <label>


            E-mail


            <input type="email" name="payer_email" placeholder="email@exemplo.com">


          </label>


        </div>


        <div class="form-grid">


          <label>


            CEP


            <input type="text" name="address_zip" placeholder="Opcional">


          </label>


          <label>


            Número


            <input type="text" name="address_number" placeholder="Opcional">


          </label>


          <label>


            Complemento


            <input type="text" name="address_complement" placeholder="Apartamento, bloco...">


          </label>


        </div>


        <div class="modal-actions">


          <button type="button" class="btn-cancel" data-close-modal>Cancelar</button>


          <button type="submit" class="btn-submit">Gerar link</button>


        </div>


      </form>


    </div>


  </div>





  <script>


    document.addEventListener('DOMContentLoaded', function () {


      const modal = document.getElementById('infinity-modal');


      const form = document.getElementById('infinity-form');


      const actionTemplate = form.dataset.actionTemplate;


      const packageNameEl = document.getElementById('infinity-package-name');


      const packagePriceEl = document.getElementById('infinity-package-price');


      const packageEcoinEl = document.getElementById('infinity-package-ecoin');


      const defaultName = modal.dataset.playerName || '';


      const defaultEmail = modal.dataset.playerEmail || '';





      function openModal(button) {


        const slug = button.dataset.slug;


        const pkgName = button.dataset.packageName || '';


        const pkgPrice = button.dataset.packagePrice || '';


        const pkgEcoin = button.dataset.ecoin || '';


        form.action = actionTemplate.replace('__SLUG__', slug);


        packageNameEl.textContent = pkgName;


        packagePriceEl.textContent = pkgPrice;


        packageEcoinEl.textContent = pkgEcoin;


        form.payer_name.value = defaultName;


        form.payer_email.value = defaultEmail;


        form.payer_document.value = '';


        form.payer_phone.value = '';


        form.address_zip.value = '';


        form.address_number.value = '';


        form.address_complement.value = '';


        modal.classList.add('is-open');


      }





      function closeModal() {


        modal.classList.remove('is-open');


      }





      document.querySelectorAll('.btn-infinity-modal').forEach(function (btn) {


        btn.addEventListener('click', function () { openModal(btn); });


      });





      modal.querySelectorAll('[data-close-modal]').forEach(function (el) {


        el.addEventListener('click', closeModal);


      });





      document.addEventListener('keydown', function (e) {


        if (e.key === 'Escape') {


          closeModal();


        }


      });


    });


  </script>


      </div>

  </div>

@endsection











