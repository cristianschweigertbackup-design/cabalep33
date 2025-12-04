@extends('layouts.app')



@section('title', 'Minha Conta')



@section('content')

  @php

    $loginAt = $row->LoginTime ?? null;

    $logoutAt = $row->LogoutTime ?? null;

    $playTime = $row->PlayTime ?? '-';



    $maskEmail = static function (?string $email): string {

        if (!$email) {

            return 'N/A';

        }



        $parts = explode('@', $email, 2);

        $local = $parts[0] ?? '';

        $domain = $parts[1] ?? '';



        if ($local === '') {

            return 'N/A';

        }



        $visibleLocal = substr($local, 0, min(2, strlen($local)));

        $maskedLocal = $visibleLocal . str_repeat('*', max(strlen($local) - strlen($visibleLocal), 3));



        if ($domain === '') {

            return $maskedLocal;

        }



        $domainPieces = explode('.', $domain);

        $lead = $domainPieces[0] ?? '';

        if ($lead !== '') {

            $domainPieces[0] = substr($lead, 0, 1) . str_repeat('*', max(strlen($lead) - 1, 1));

        }



        return $maskedLocal . '@' . implode('.', $domainPieces);

    };



    $formatDateTime = static function ($value, string $format = 'd/m/Y H:i'): string {

        if ($value instanceof \DateTimeInterface) {

            return $value->format($format);

        }



        if ($value === null || $value === '') {

            return 'N/A';

        }



        try {

            return \Illuminate\Support\Carbon::parse($value)->format($format);

        } catch (\Throwable $throwable) {

            return 'N/A';

        }

    };



    $maskedEmail = $maskEmail($row->email ?? null);

    $createdAt = $formatDateTime($row->CreateDate ?? null, 'd/m/Y');

    $loginDisplay = $formatDateTime($loginAt);

    $logoutDisplay = $formatDateTime($logoutAt);

    $lastIp = $row->LastIp ?? 'N/A';



    $accountDetails = [
        ['label' => 'Usuário', 'value' => $player['ID']],
        ['label' => 'E-mail', 'value' => $maskedEmail],
        ['label' => 'Último login', 'value' => $loginDisplay],
        ['label' => 'Último logout', 'value' => $logoutDisplay],
        ['label' => 'Último IP', 'value' => $lastIp],
    ];

    $quickLinks = [
        ['label' => 'Personagens', 'description' => 'Gerencie resets, distribuição e inventário.', 'href' => url('/conta/personagens')],
        ['label' => 'Loja', 'description' => 'Acesse itens exclusivos e pacotes.', 'href' => url('/loja')],
        ['label' => 'Doações', 'description' => 'Reforce sua conta com créditos.', 'href' => route('donations.index')],
        ['label' => 'Suporte', 'description' => 'Precisa de ajuda? Abra um ticket.', 'href' => url('/suporte')],
    ];

  @endphp



  <style>

    .account-wrap { display:grid; grid-template-columns:280px 1fr; gap:22px; }

    @media (max-width: 1080px) { .account-wrap { grid-template-columns:1fr; } }

    .account-sidebar { background:linear-gradient(180deg,rgba(20,12,8,.95),rgba(12,7,4,.92)); border:1px solid rgba(255,180,50,.18); border-radius:24px; padding:24px; position:sticky; top:120px; height:fit-content; box-shadow:0 35px 65px rgba(5,3,1,.65); color:#ffedd4; }

    @media (max-width: 1080px) { .account-sidebar { position:relative; top:auto; } }

    .account-profile { display:flex; gap:14px; align-items:center; margin-bottom:18px; }

    .account-profile img { width:56px; height:56px; border-radius:16px; border:1px solid rgba(255,180,50,.25); box-shadow:0 0 18px rgba(255,138,76,.35); }

    .account-profile span { text-transform:uppercase; letter-spacing:.24em; font-size:10px; color:rgba(255,207,145,.8); display:block; }

    .account-profile h2 { margin:4px 0 2px; font-size:22px; color:#fff7e6; }

    .account-profile small { color:#e0c7ac; }



    .account-nav { display:flex; flex-direction:column; gap:6px; margin-bottom:20px; }
    .account-nav-label { text-transform:uppercase; font-size:10px; letter-spacing:.28em; color:#ffce83; margin:18px 0 8px; }
    .account-nav a,
    .account-nav button { display:flex; align-items:center; justify-content:space-between; gap:12px; padding:10px 14px; border-radius:14px; border:1px solid rgba(255,180,50,.2); background:rgba(255,138,76,.08); color:#ffe8cf; text-decoration:none; font-size:13px; letter-spacing:.08em; transition:.25s; cursor:pointer; }
    .account-nav a::after { content:""; width:6px; height:6px; border-radius:50%; background:linear-gradient(120deg,#ffb347,#f97316); box-shadow:0 0 12px rgba(255,179,71,.55); }
    .account-nav button { border:1px solid rgba(255,180,50,.3); background:rgba(255,138,76,.12); }
    .account-nav button::after { content:"\25BE"; font-size:.9rem; color:rgba(255,230,200,.9); transition:transform .2s ease; }
    .account-nav button.active::after { transform:rotate(180deg); }
    .account-nav a:hover, .account-nav a.active,
    .account-nav button:hover, .account-nav button.active { border-color:rgba(255,219,170,.9); background:rgba(255,138,76,.2); color:#fff; box-shadow:0 0 18px rgba(255,195,138,.35); }
    .account-nav-sub { display:none; flex-direction:column; gap:4px; margin:6px 0 12px 16px; }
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
    .logout-btn { width:100%; margin-top:18px; background:linear-gradient(120deg,#ff8a3c,#de3e1f); border:none; color:#fff; font-weight:700; letter-spacing:.18em; text-transform:uppercase; padding:12px 16px; border-radius:12px; cursor:pointer; transition:.25s; box-shadow:0 12px 24px rgba(222,62,31,.35); }

    .logout-btn:hover { filter:brightness(1.05); }



    .account-main { display:flex; flex-direction:column; gap:24px; }

    .account-hero { background:linear-gradient(120deg,rgba(255,138,76,.25),rgba(19,12,8,.95)); border:1px solid rgba(255,180,50,.2); border-radius:24px; padding:28px; box-shadow:0 35px 70px rgba(5,3,1,.6); position:relative; overflow:hidden; }

    .account-hero::after { content:""; position:absolute; inset:0; background:radial-gradient(circle at top right,rgba(255,180,50,.25),transparent 55%); pointer-events:none; }

    .account-hero-content { position:relative; z-index:1; display:flex; flex-wrap:wrap; justify-content:space-between; gap:16px; align-items:flex-start; }

    .account-hero h1 { margin:6px 0 0; font-size:2rem; color:#fff7e6; }

    .hero-badges { display:flex; gap:10px; flex-wrap:wrap; }

    .hero-badge { padding:6px 12px; border-radius:999px; border:1px solid rgba(255,180,50,.35); text-transform:uppercase; letter-spacing:.22em; font-size:10px; color:#ffcf91; background:rgba(0,0,0,.25); }

    .hero-stats { display:grid; grid-template-columns:repeat(auto-fit,minmax(160px,1fr)); gap:18px; margin-top:20px; }

    .hero-stats li { list-style:none; padding:14px 16px; border-radius:16px; border:1px solid rgba(255,180,50,.18); background:rgba(13,9,6,.86); color:#ffe7c7; }

    .hero-stats span { display:block; text-transform:uppercase; letter-spacing:.22em; font-size:10px; color:#ffd199; margin-bottom:6px; }

    .hero-stats strong { font-size:1.05rem; color:#fff; }



    .stat-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:18px; }

    .stat-card { border-radius:18px; padding:18px 20px; color:#fff7e8; border:1px solid rgba(255,180,50,.16); box-shadow:0 20px 48px rgba(5,3,1,.55); position:relative; overflow:hidden; background:rgba(13,9,6,.94); }

    .stat-card::after { content:""; position:absolute; inset:0; opacity:.22; background:radial-gradient(circle at 30% -10%,rgba(255,195,140,.55),transparent 60%); }

    .stat-card > * { position:relative; z-index:1; }

    .stat-label { text-transform:uppercase; letter-spacing:.24em; font-size:10px; color:#ffcf91; }

    .stat-value { font-size:1.7rem; font-weight:700; margin-top:6px; }

    .stat-card.ecoin { border-color:rgba(255,180,50,.35); background:linear-gradient(135deg,rgba(255,180,50,.22),rgba(22,14,8,.95)); }

    .stat-card.force { border-color:rgba(255,138,76,.35); background:linear-gradient(135deg,rgba(255,138,76,.22),rgba(22,13,8,.95)); }

    .stat-card.alz { border-color:rgba(248,113,113,.35); background:linear-gradient(135deg,rgba(248,113,113,.2),rgba(24,12,10,.95)); }

    .stat-card.play { border-color:rgba(255,219,170,.3); background:linear-gradient(135deg,rgba(255,219,170,.2),rgba(24,16,10,.95)); }



    .account-panel { border-radius:24px; border:1px solid rgba(255,180,50,.14); background:rgba(13,9,6,.95); padding:24px; box-shadow:0 25px 45px rgba(5,3,1,.55); color:#ffe8cf; }

    .panel-header { display:flex; flex-direction:column; gap:6px; margin-bottom:20px; }

    .panel-header h3 { margin:0; font-size:22px; color:#fff7e6; }

    .panel-header span { text-transform:uppercase; letter-spacing:.22em; font-size:10px; color:#ffcf91; }



    .info-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:16px; }

    .info-card { border-radius:18px; border:1px solid rgba(255,180,50,.12); background:rgba(32,21,14,.85); padding:16px; }

    .info-label { text-transform:uppercase; letter-spacing:.22em; font-size:10px; color:#ffcc85; }

    .info-value { display:block; margin-top:6px; font-size:1rem; color:#fff5e3; word-break:break-all; }



    .quick-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(200px,1fr)); gap:16px; }

    .quick-card { text-decoration:none; border-radius:18px; border:1px solid rgba(255,180,50,.18); padding:18px; background:linear-gradient(135deg,rgba(255,138,76,.18),rgba(20,12,8,.9)); color:#fff7ec; transition:.25s; min-height:140px; display:flex; flex-direction:column; box-shadow:0 18px 36px rgba(5,3,1,.55); }

    .quick-card span { text-transform:uppercase; letter-spacing:.22em; font-size:10px; color:#ffd199; }

    .quick-card h4 { margin:8px 0 6px; font-size:18px; }

    .quick-card p { color:#e5cdb4; margin:0; flex:1; }

    .quick-card:hover { border-color:rgba(255,219,170,.75); transform:translateY(-4px); box-shadow:0 24px 48px rgba(5,3,1,.6); }

  </style>



  <div class="breadcrumbs">

    <a href="{{ route('home') }}">Home</a> <span></span> <strong>Minha Conta</strong>

  </div>



  <div class="account-wrap">

        @include('partials.account-sidebar', ['sidebarActive' => 'overview', 'playerSidebar' => $player ?? null])



    <section class="account-main" id="overview">

      <div class="account-hero">

        <div class="account-hero-content">

          <div>

            <span class="hero-badge">Conta ativa</span>

            <h1>{{ config('app.name') }}</h1>

          </div>

        </div>

        <ul class="hero-stats">

          <li>

            <span>Último login</span>

            <strong>{{ $loginDisplay }}</strong>

          </li>

          <li>

            <span>Último logout</span>

            <strong>{{ $logoutDisplay }}</strong>

          </li>

          <li>

            <span>Último IP</span>

            <strong>{{ $lastIp }}</strong>

          </li>

        </ul>

      </div>



      <div class="stat-grid">

        <div class="stat-card ecoin">

          <span class="stat-label">E-coin</span>

          <div class="stat-value">{{ number_format($ecoin ?? 0) }}</div>

        </div>

        <div class="stat-card force">

          <span class="stat-label">Force Gem</span>

          <div class="stat-value">{{ number_format($forceGem ?? 0) }}</div>

        </div>

        <div class="stat-card alz">

          <span class="stat-label">Total Alz</span>

          @php

            $formattedAlz = number_format($totalAlz ?? 0, 0, ',', '.');

            if (($totalAlz ?? 0) >= 1_000_000_000) {

                $formattedAlz = number_format(($totalAlz ?? 0) / 1_000_000_000, 2, ',', '.') . ' bi';

            } elseif (($totalAlz ?? 0) >= 1_000_000) {

                $formattedAlz = number_format(($totalAlz ?? 0) / 1_000_000, 2, ',', '.') . ' kk';

            }

          @endphp

          <div class="stat-value">{{ $formattedAlz }}</div>

        </div>

        <div class="stat-card play">

          <span class="stat-label">Tempo de jogo</span>

          <div class="stat-value">{{ $playTime }}</div>

        </div>

      </div>



      <div class="account-panel">

        <div class="panel-header">

          <h3>Dados da conta</h3>

          <span>Informações principais</span>

        </div>

        <div class="info-grid">

          @foreach ($accountDetails as $detail)

            <div class="info-card">

              <span class="info-label">{{ $detail['label'] }}</span>

              <span class="info-value">{{ $detail['value'] }}</span>

            </div>

          @endforeach

        </div>

      </div>



      <div class="account-panel">

        <div class="panel-header">

          <h3>Ações rápidas</h3>

          <span>Atalhos para o que você mais usa</span>

        </div>

        <div class="quick-grid">

          @foreach($quickLinks as $link)

            <a class="quick-card" href="{{ $link['href'] }}">

              <span>[ acesso rápido ]</span>

              <h4>{{ $link['label'] }}</h4>

              <p>{{ $link['description'] }}</p>

            </a>

          @endforeach

        </div>

      </div>

    </section>

  </div>

@endsection








