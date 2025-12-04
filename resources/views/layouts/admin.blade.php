<!doctype html>
<html lang="pt-BR" data-bs-theme="dark">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <meta name="theme-color" content="#0e0f14">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
      html { font-size: 15px; }
      @media (max-width: 480px) { html { font-size: 14px; } }
      :root {
        --brand: {{ config('brand.color') }};
        --accent: {{ config('brand.accent') }};
        /* Override Bootstrap body color (#212529) to white */
        --bs-body-color: #ffffff;
      }
      :root {
        --brand: #3b82f6;
        --accent: #22d3ee;
      }

      html[data-theme="dark"] {
        --bg: #0b0d14; --bg-2:#0f1322; --panel: #121425; --panel-2:#171a2e;
        --text: #e8e9f0; --muted:#a2a5b8;
        --brand-2:#7dd3fc; --warn:#f59e0b; --danger:#ef4444;
        --ring: rgba(88, 199, 250, .35);
        --border: #22243a;
        --shadow: 0 10px 30px rgba(5, 10, 25, .6), inset 0 1px 0 rgba(255,255,255,.03);
      }
      html[data-theme="light"] {
        --bg: #f6f7fb; --bg-2:#eef1f8; --panel: #ffffff; --panel-2:#f5f7fd;
        --text: #546180ff; --muted:#52607a;
        --brand-2:#5fb8ff; --warn:#b45309; --danger:#b91c1c;
        --ring: rgba(59, 160, 255, .25);
        --border: #e2e8f0;
        --shadow: 0 10px 25px rgba(15, 23, 42, .08), inset 0 1px 0 rgba(255,255,255,.8);
      }
      * { box-sizing: border-box; }
      body { margin:0; font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Ubuntu, Cantarell, 'Helvetica Neue', Arial, 'Noto Sans', 'Apple Color Emoji', 'Segoe UI Emoji'; background: radial-gradient(1200px 600px at 70% -10%, rgba(59,160,255,.12), transparent 60%), radial-gradient(900px 500px at 10% 0%, rgba(110,231,183,.10), transparent 60%), var(--bg); color: var(--text); }
      /* Global site background image layer */
      html::before { content:""; position: fixed; inset: 0; z-index: -1; pointer-events: none;
        background-image: url('{{ asset('images/site-bg.jpg') }}'), url('{{ asset('images/site-bg.svg') }}');
        background-size: cover; background-position: center; background-repeat: no-repeat; filter: saturate(1.05) brightness(.9);
        opacity: .22; }
      a { color: inherit; text-decoration: none; }
      header { position: sticky; top: 0; z-index: 500; background: linear-gradient(180deg, rgba(20,22,37,.9), rgba(20,22,37,.75)); backdrop-filter: blur(8px); border-bottom: 1px solid var(--border); box-shadow: 0 12px 30px rgba(5, 10, 25, .32); }
      .container { max-width: 1200px; margin: 0 auto; padding: 0 18px; }
      .nav { display: flex; align-items: center; justify-content: space-between; height: 64px; }
      .brand { display:flex; align-items:center; gap:10px; font-weight: 800; color: var(--brand); letter-spacing: .4px; font-size: 18px; }
      .brand i { width:10px; height:10px; border-radius:999px; background: radial-gradient(circle at 30% 30%, var(--brand-2), var(--brand)); box-shadow: 0 0 18px #3ba0ff66; }
      .links { display: flex; align-items:center; gap: 6px; }
      .links a, .links button, .links .a { padding: 9px 12px; border-radius: 8px; color: var(--muted); border: 1px solid transparent; text-decoration: none; }
      .links a.active, .links a:hover { color: var(--text); background: #1a1d33; border-color: #1f2340; text-decoration: none; }
      .cta { background: linear-gradient(90deg, var(--brand), var(--accent)); color: #0a0c16 !important; font-weight: 800; box-shadow: var(--shadow); }
      .cta:hover { filter: brightness(1.05); }
      .menu-toggle { display:none; }
      @media (max-width: 860px) {
        .links { display:none; position: absolute; top:64px; right: 18px; background: rgba(18,20,37,.95); border:1px solid var(--border); border-radius:12px; padding:10px; flex-direction: column; width: 70%; max-width: 360px; }
        .links.show { display:flex; }
        .menu-toggle { display:block; background:none; color:var(--text); border:1px solid var(--border); padding:8px 10px; border-radius:8px; }
      }
      main { padding: 28px 0 48px; }
      .panel { position: relative; z-index: 0; background: linear-gradient(180deg, var(--panel), var(--panel-2)); border: 1px solid var(--border); border-radius: 14px; padding: 20px; box-shadow: var(--shadow); }
      footer { color: var(--muted); border-top: 1px solid var(--border); padding: 18px 0 32px; text-align: center; }

      /* Hero */
      .hero { position: relative; border-radius: 16px; overflow: hidden; border: 1px solid var(--border); background: #0f1324; min-height: 320px; display: grid; place-items: center; text-align: center; box-shadow: var(--shadow); }
      .hero::before { content: ""; position: absolute; inset: 0; background: radial-gradient(60% 60% at 50% 35%, rgba(59,160,255,.28), rgba(0,0,0,.45)); z-index: 1; }
      .hero::after { content: ""; position: absolute; inset: 0; background-image: url('{{ asset('images/hero.jpg') }}'), url('{{ asset('images/hero.svg') }}'); background-size: cover; background-position: center; filter: brightness(0.6); z-index: 0; }
      .hero.has-slides::after { display: none; }
      .hero-inner { position: relative; z-index: 12; padding: 72px 18px; max-width: 980px; }
      .hero h1 { margin: 0 0 14px; font-size: clamp(30px, 4.6vw, 50px); letter-spacing: .3px; }
      .hero p { margin: 0 0 22px; color: var(--muted); font-size: clamp(14px, 2.2vw, 18px); }
      /* Use Bootstrap buttons; minimal theme tweaks */
      .btn { font-weight:700; letter-spacing:.2px; }
      .btn-primary { background-image: linear-gradient(90deg, var(--brand), var(--accent)); border:0; color:#0a0c16; }
      .btn-primary:hover { filter: brightness(1.05) saturate(1.05); }
      .btn-outline-light { --bs-btn-color:#e8e9f0; --bs-btn-border-color:rgba(255,255,255,.35); --bs-btn-hover-bg:rgba(255,255,255,.12); --bs-btn-hover-border-color:rgba(255,255,255,.55); }
      .hero .btn { position:relative; z-index:12; }
@keyframes spin { to { transform: rotate(360deg); } }
      @media (prefers-reduced-motion: reduce) { .btn { transition:none; } .btn:hover { transform:none; } }
      .badges { display:flex; gap:8px; justify-content:center; margin-bottom: 10px; }
      .badge { display:inline-flex; align-items:center; gap:8px; padding:6px 10px; border-radius:999px; background: rgba(26,30,49,.7); border:1px solid var(--border); color: var(--muted); }
      .badge i { width:8px; height:8px; border-radius:999px; background: linear-gradient(90deg, var(--brand), var(--accent)); box-shadow: 0 0 12px #3ba0ff77; }
      .hero-slides { position: absolute; inset: 0; z-index: 0; pointer-events: none; }
      .hero-slides .slide { position: absolute; inset:0; background-size: cover; background-position: center; opacity: 0; transition: opacity .8s ease; pointer-events: none; }
      .hero-slides .slide.show { opacity: 1; }

      /* Sections */
      .stack { display: grid; gap: 22px; }
      .grid { display: grid; gap: 16px; grid-template-columns: repeat(1, minmax(0,1fr)); }
      @media (min-width: 700px) { .grid { grid-template-columns: repeat(2, minmax(0,1fr)); } }
      @media (min-width: 980px) { .grid { grid-template-columns: repeat(3, minmax(0,1fr)); } }
      .card { background: linear-gradient(180deg, var(--panel), var(--panel-2)); border: 1px solid var(--border); border-radius: 14px; padding: 16px; box-shadow: var(--shadow); }
      .card h3 { margin-top: 0; }
      .meta { color: var(--muted); font-size: 12px; }
      .h5, h5 { font-size: 1.05rem; }
      .thumb { aspect-ratio: 16 / 9; width:100%; border-radius: 10px; background: linear-gradient(135deg, #19203d, #11162f); border:1px solid var(--border); object-fit: cover; }
      .statbar { height: 10px; background: #171a2e; border-radius: 999px; overflow: hidden; border: 1px solid var(--border); }
      .statbar > i { display: block; height: 100%; background: linear-gradient(90deg, #3ba0ff, #5bffbf); box-shadow: inset 0 0 12px rgba(255,255,255,.06); }
      .chip { display:inline-block; padding:4px 8px; border-radius:999px; background:#171a2e; border:1px solid var(--border); color:var(--muted); font-size:12px; }
      /* custom two-column layout (avoid clash with Bootstrap .row) */
      .two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 22px; }
      @media (max-width: 700px) { .two-col { grid-template-columns: 1fr; } }

      /* Class icon ring */
      .icon-ring { width:44px; height:44px; border-radius:999px; padding:2px; background: linear-gradient(135deg, var(--brand), var(--accent)); display:inline-flex; }
      .icon-ring img { width:102%; height:102%; border-radius:999px; background:#0c1022; border:1px solid var(--border); }

      /* Start card */
      .cta-start { position: relative; overflow: hidden; }
      .cta-start::before { content:""; position:absolute; inset:-40% -20% auto -20%; height:200px; background: radial-gradient(600px 160px at 50% 50%, rgba(59,160,255,.25), transparent 70%); pointer-events:none; }
      .cta-start::after { content:""; position:absolute; inset:auto -30% -40% -30%; height:180px; background: radial-gradient(600px 160px at 50% 50%, rgba(110,231,183,.18), transparent 70%); pointer-events:none; }
      .list-check { list-style:none; padding-left:0; margin: 10px 0 18px; display:grid; gap:10px; }
      .list-check li { display:flex; align-items:flex-start; gap:10px; }
      .list-check i { flex:0 0 22px; height:22px; border-radius:999px; background: linear-gradient(135deg, var(--brand), var(--accent)); display:inline-grid; place-items:center; color:#0a0c16; font-size:14px; font-weight:900; box-shadow: 0 6px 18px rgba(59,160,255,.28); }
      .btn-download { display:flex; align-items:center; gap:10px; }
      .btn-download svg { width:20px; height:20px; }

      /* News cards */
      .news-grid { --gap: 16px; }
      .news-card { display:flex; flex-direction:column; gap:10px; }
      .news-card .thumb-wrap { position:relative; border-radius:10px; overflow:hidden; border:1px solid var(--border); aspect-ratio: 16 / 9; background: linear-gradient(135deg, #19203d, #11162f); }
      .news-card .thumb-wrap img { display:block; width:100%; height:100%; object-fit:cover; }
      /* Ensure fallback .thumb fills the wrapper */
      .news-card .thumb-wrap .thumb { width:100%; height:100%; aspect-ratio: auto; background: transparent; border:0; }
      .news-card .date-badge { position:absolute; top:10px; left:10px; padding:4px 8px; font-size:12px; border-radius:999px; background: rgba(26,30,49,.7); color:var(--text); border:1px solid rgba(255,255,255,.08); backdrop-filter: blur(6px); }
      .clamp-2 { display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
      .news-card .readmore { font-size:13px; color: var(--brand); }
    </style>
  </head>
  <body>
    <header>
      <div class="container nav">
        <a class="brand" href="{{ route('home') }}">
          @if(config('brand.logo'))
            <img src="{{ asset(config('brand.logo')) }}" alt="{{ config('app.name') }}" style="height:80px;display:block"/>
          @else
            <i></i>
            <span class="visually-hidden">{{ config('app.name') }}</span>
          @endif
        </a>
        <div style="display:flex; align-items:center; gap:8px">
          <button class="menu-toggle" onclick="document.querySelector('.links').classList.toggle('show')">Menu</button>
          <button id="themeToggle" class="menu-toggle" title="Alternar tema">Tema</button>
        </div>
        <nav class="links">
          <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">In&iacute;cio</a>
          <a href="{{ route('downloads') }}" class="{{ request()->routeIs('downloads') ? 'active' : '' }}">Downloads</a>
          <a href="{{ route('register') }}" class="{{ request()->routeIs('register') ? 'active' : '' }}">Registro</a>
          <a href="{{ route('rankings') }}" class="{{ request()->routeIs('rankings') ? 'active' : '' }}">Rankings</a>
          <a href="{{ route('status') }}" class="{{ request()->routeIs('status') ? 'active' : '' }}">Status</a>
          <a href="{{ route('donations.index') }}" class="{{ request()->routeIs('donations.*') ? 'active' : '' }}">Doacoes</a>
          <a href="{{ route('news') }}" class="{{ request()->routeIs('news') ? 'active' : '' }}">Not&iacute;cias</a>
          @if(session('player'))
            <a href="{{ route('player.account') }}" class="{{ request()->routeIs('player.account') ? 'active' : '' }}">Minha Conta</a>
          @else
            <a href="{{ route('player.login') }}" class="{{ request()->routeIs('player.login') ? 'active' : '' }}">Entrar</a>
          @endif
        </nav>
      </div>
    </header>

    <main class="container">
      <div class="panel">
        @yield('content')
      </div>
    </main>

    <footer>
      <div class="container">&copy; {{ date('Y') }} {{ config('app.name') }}. Todos os direitos reservados.</div>
    </footer>
    @includeIf('partials.toasts')
    <script>
      // Theme init
      (function(){
        try {
          const saved = localStorage.getItem('theme');
          const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
          const theme = saved || (prefersDark ? 'dark' : 'light');
          document.documentElement.setAttribute('data-theme', theme);
        } catch(e) {}
      })();
      // Toggle
      document.getElementById('themeToggle')?.addEventListener('click', function(){
        const html = document.documentElement;
        const next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        html.setAttribute('data-theme', next);
        try { localStorage.setItem('theme', next); } catch(e) {}
      });
      // Close mobile menu on navigation click
      document.querySelectorAll('.links a').forEach(a=>a.addEventListener('click',()=>document.querySelector('.links')?.classList.remove('show')));
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    @stack('scripts')
  </body>
  </html>
