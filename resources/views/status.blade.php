@extends('layouts.app')

@section('content')
  <style>
    .status-page{display:flex;flex-direction:column;gap:24px}
    .status-hero{position:relative;padding:32px;border-radius:24px;background:linear-gradient(135deg,rgba(21,28,56,.95),rgba(39,18,55,.88));border:1px solid rgba(255,255,255,.09);box-shadow:0 28px 60px rgba(5,12,32,.48);overflow:hidden}
    .status-hero::before,
    .status-hero::after{content:"";position:absolute;width:480px;height:480px;border-radius:50%;filter:blur(80px);opacity:.6;animation:floatOrbit 12s ease-in-out infinite}
    .status-hero::before{left:-220px;top:-260px;background:radial-gradient(circle at center,rgba(56,189,248,.45),rgba(14,116,144,0))}
    .status-hero::after{right:-240px;bottom:-260px;background:radial-gradient(circle at center,rgba(192,132,252,.42),rgba(88,28,135,0));animation-delay:-6s}
    .status-hero-content{position:relative;z-index:1;display:grid;gap:12px}
    .status-kicker{margin:0;font-size:11px;letter-spacing:.18em;text-transform:uppercase;color:rgba(226,232,240,.66)}
    .status-title{margin:0;font-size:32px;font-weight:700;color:#f8fafc;text-shadow:0 10px 30px rgba(15,23,42,.5)}
    .status-meta{display:flex;flex-wrap:wrap;gap:12px;align-items:center}
    .status-pill{display:inline-flex;align-items:center;gap:8px;padding:8px 16px;border-radius:999px;background:rgba(15,23,42,.72);border:1px solid rgba(148,163,184,.25);backdrop-filter:blur(14px);color:rgba(226,232,240,.82);font-size:13px;font-weight:500}
    .status-pill .pill-dot{width:10px;height:10px;border-radius:50%;background:linear-gradient(130deg,#7dd3fc,#38bdf8);box-shadow:0 0 12px rgba(56,189,248,.5)}
    .status-actions{position:relative;z-index:1;display:flex;align-items:flex-start;justify-content:flex-end}
    #stRefresh{background:rgba(59,130,246,.16);color:#eff6ff;border:1px solid rgba(96,165,250,.35);padding:11px 20px;border-radius:16px;font-size:14px;font-weight:600;letter-spacing:.02em;text-transform:uppercase;transition:transform .22s ease,box-shadow .22s ease,background .22s ease}
    #stRefresh:hover{transform:translateY(-2px);background:rgba(59,130,246,.22);box-shadow:0 18px 36px rgba(37,99,235,.28)}
    #stRefresh:active{transform:translateY(0);box-shadow:0 10px 25px rgba(37,99,235,.18)}
    .status-grid{position:relative;z-index:1;display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:18px}
    .status-item{position:relative;padding:24px;border-radius:22px;background:linear-gradient(160deg,rgba(19,23,43,.94),rgba(26,16,45,.88));border:1px solid rgba(148,163,184,.18);overflow:hidden;transition:transform .25s ease,box-shadow .25s ease,border-color .25s ease,background .35s ease}
    .status-item::before{content:"";position:absolute;inset:0;border-radius:inherit;background:radial-gradient(circle at top left,rgba(56,189,248,.08),transparent 55%);opacity:.8;pointer-events:none}
    .status-item:hover{transform:translateY(-4px);box-shadow:0 24px 48px rgba(15,23,42,.45)}
    .status-item.is-loading::after{content:"";position:absolute;inset:-40%;background:linear-gradient(120deg,rgba(255,255,255,0),rgba(255,255,255,.12),rgba(255,255,255,0));background-size:220% 220%;animation:shimmer 1.6s linear infinite;mix-blend-mode:screen;opacity:.7}
    .status-item-content{position:relative;z-index:1;display:flex;align-items:center;gap:18px}
    .status-item-icon{position:relative;width:52px;height:52px;border-radius:18px;background:linear-gradient(140deg,rgba(59,130,246,.25),rgba(14,116,144,.18));display:flex;align-items:center;justify-content:center;box-shadow:0 12px 30px rgba(15,23,42,.5)}
    .status-item-icon::after{content:"";position:absolute;inset:6px;border-radius:14px;background:rgba(15,23,42,.9)}
    .status-item-icon span{position:relative;width:18px;height:18px;border-radius:50%;background:linear-gradient(140deg,#93c5fd,#38bdf8);box-shadow:0 0 16px rgba(56,189,248,.56)}
    .status-item-body{flex:1;display:grid;gap:4px}
    .status-item-label{font-size:16px;font-weight:600;color:#f8fafc}
    .status-item-sub{font-size:13px;font-weight:500;color:rgba(148,163,184,.92);letter-spacing:.02em;text-transform:uppercase}
    .status-indicator{display:flex;align-items:center;justify-content:center;position:relative;width:44px;height:44px;border-radius:14px;background:rgba(15,23,42,.72);border:1px solid rgba(148,163,184,.25);box-shadow:0 12px 30px rgba(15,23,42,.4)}
    .status-indicator .indicator-dot{width:12px;height:12px;border-radius:50%;background:linear-gradient(140deg,#60a5fa,#2563eb);box-shadow:0 0 16px rgba(37,99,235,.45);transition:background .25s ease,box-shadow .25s ease}
    .status-indicator .indicator-glow{position:absolute;inset:12px;border-radius:50%;background:radial-gradient(circle,rgba(96,165,250,.4),transparent);opacity:.45;transition:opacity .25s ease}
    .status-item.is-online{border-color:rgba(16,185,129,.5);background:linear-gradient(160deg,rgba(17,37,33,.94),rgba(16,25,36,.9));box-shadow:0 26px 46px rgba(16,185,129,.22)}
    .status-item.is-online .indicator-dot{background:linear-gradient(150deg,#34d399,#059669);box-shadow:0 0 22px rgba(16,185,129,.5)}
    .status-item.is-online .indicator-glow{background:radial-gradient(circle,rgba(74,222,128,.45),transparent);opacity:.75}
    .status-item.is-online .status-item-sub{color:rgba(134,239,172,.95)}
    .status-item.is-offline{border-color:rgba(248,113,113,.48);background:linear-gradient(160deg,rgba(45,19,35,.95),rgba(27,16,32,.9));box-shadow:0 26px 46px rgba(248,113,113,.22)}
    .status-item.is-offline .indicator-dot{background:linear-gradient(150deg,#f87171,#dc2626);box-shadow:0 0 18px rgba(248,113,113,.55)}
    .status-item.is-offline .indicator-glow{background:radial-gradient(circle,rgba(252,165,165,.45),transparent);opacity:.8}
    .status-item.is-offline .status-item-sub{color:rgba(252,165,165,.85)}
    .status-item.is-loading .indicator-dot{animation:pulse 1.2s ease-in-out infinite;opacity:.6}
    .status-state{display:inline-flex;align-items:center;gap:10px;padding:9px 15px;border-radius:999px;border:1px solid rgba(59,130,246,.35);background:rgba(15,23,42,.78);color:rgba(219,234,254,.92);font-size:13px;font-weight:600;text-transform:uppercase;letter-spacing:.08em;transition:background .3s ease,border-color .3s ease,color .3s ease,box-shadow .3s ease}
    .status-state .state-dot{width:12px;height:12px;border-radius:50%;background:linear-gradient(135deg,#60a5fa,#2563eb);box-shadow:0 0 0 4px rgba(37,99,235,.24);transition:background .3s ease,box-shadow .3s ease}
    .status-state.sync{border-color:rgba(96,165,250,.4);box-shadow:0 18px 38px rgba(37,99,235,.2)}
    .status-state.online{border-color:rgba(16,185,129,.45);background:rgba(6,95,70,.75);box-shadow:0 18px 38px rgba(16,185,129,.22);color:rgba(209,250,229,.95)}
    .status-state.online .state-dot{background:linear-gradient(135deg,#34d399,#059669);box-shadow:0 0 0 4px rgba(16,185,129,.22)}
    .status-state.partial{border-color:rgba(251,191,36,.48);background:rgba(120,53,15,.78);box-shadow:0 18px 38px rgba(251,191,36,.22);color:rgba(255,237,213,.95)}
    .status-state.partial .state-dot{background:linear-gradient(135deg,#facc15,#d97706);box-shadow:0 0 0 4px rgba(217,119,6,.2)}
    .status-state.offline{border-color:rgba(248,113,113,.48);background:rgba(127,29,29,.78);box-shadow:0 18px 38px rgba(248,113,113,.22);color:rgba(254,226,226,.95)}
    .status-state.offline .state-dot{background:linear-gradient(135deg,#f87171,#dc2626);box-shadow:0 0 0 4px rgba(220,38,38,.22)}
    .status-state.error{border-color:rgba(239,68,68,.55);background:rgba(88,28,28,.8);box-shadow:0 18px 38px rgba(239,68,68,.24);color:rgba(254,226,226,.96)}
    .status-state.error .state-dot{background:linear-gradient(135deg,#f87171,#b91c1c);box-shadow:0 0 0 4px rgba(185,28,28,.24)}
    @keyframes shimmer{0%{background-position:-120% -120%}100%{background-position:120% 120%}}
    @keyframes pulse{0%,100%{transform:scale(.85);opacity:.5}50%{transform:scale(1);opacity:1}}
    @keyframes floatOrbit{0%,100%{transform:translate3d(0,0,0)}50%{transform:translate3d(10px,20px,0)}}
    @media (prefers-reduced-motion:reduce){
      *,*::before,*::after{animation-duration:.01ms !important;animation-iteration-count:1 !important;transition-duration:.01ms !important;scroll-behavior:auto !important}
    }
    @media (max-width:720px){
      .status-hero{padding:28px}
      .status-item{padding:20px}
      #stRefresh{width:100%}
      .status-actions{justify-content:flex-start}
    }
  </style>

  <div class="status-page">
    <section class="status-hero">
      <div class="status-hero-content">
        <p class="status-kicker">Monitoramento em tempo real</p>
        <h1 class="status-title">Status do Servidor</h1>
        <div class="status-meta">
          <span class="status-pill" title="{{ $host }}">
            <span class="pill-dot"></span>
            <span id="stHost">{{ $host }}</span>
          </span>
          <span class="status-state sync" id="stSummary">
            <span class="state-dot"></span>
            <span data-summary-text>Sincronizando...</span>
          </span>
        </div>
      </div>
      <div class="status-actions">
        <button id="stRefresh" type="button">Atualizar</button>
      </div>
    </section>

    <section id="stGrid" class="status-grid">
      @foreach ($ports as $p)
        <article class="status-item is-loading" data-port="{{ $p }}">
          <div class="status-item-content">
            <div class="status-item-icon"><span aria-hidden="true"></span></div>
            <div class="status-item-body">
              <span class="status-item-label">{{ $labels[$p] ?? 'Serviço' }}</span>
              <span class="status-item-sub" data-state>verificando...</span>
            </div>
            <div class="status-indicator" aria-hidden="true">
              <span class="indicator-dot"></span>
              <span class="indicator-glow"></span>
            </div>
          </div>
        </article>
      @endforeach
    </section>
  </div>

  <script>
    (function(){
      const host='{{ $host }}';
      const ports=@json($ports);
      const grid=document.getElementById('stGrid');
      const btn=document.getElementById('stRefresh');
      const summary=document.getElementById('stSummary');
      const summaryText=summary?.querySelector('[data-summary-text]');

      if(!grid){return;}

      function setSummary(state,text){
        if(!summary){return;}
        summary.classList.remove('sync','online','offline','partial','error');
        summary.classList.add(state);
        if(summaryText){summaryText.textContent=text;}
      }

      async function check(){
        try{
          const url=`{{ route('status.check') }}?host=${encodeURIComponent(host)}&ports=${ports.join(',')}&timeout=0.5`;
          const res=await fetch(url,{headers:{'X-Requested-With':'XMLHttpRequest'}});
          if(!res.ok){throw new Error('Request failed');}
          const data=await res.json();
          let onlineCount=0;
          ports.forEach(p=>{
            const el=grid.querySelector(`[data-port="${p}"]`);
            if(!el){return;}
            el.classList.remove('is-loading','is-online','is-offline');
            const ok=!!(data.statuses && data.statuses[p]);
            el.classList.add(ok?'is-online':'is-offline');
            const stateEl=el.querySelector('[data-state]');
            if(stateEl){stateEl.textContent=ok?'operante':'indisponível';}
            if(ok){onlineCount+=1;}
          });
          if(onlineCount===ports.length){
            setSummary('online','Todos os serviços online');
          }else if(onlineCount===0){
            setSummary('offline','Serviços indisponíveis');
          }else{
            setSummary('partial',`${onlineCount}/${ports.length} serviços ativos`);
          }
        }catch(e){
          console.error(e);
          grid.querySelectorAll('.status-item').forEach(el=>{
            el.classList.remove('is-loading','is-online');
            el.classList.add('is-offline');
            const stateEl=el.querySelector('[data-state]');
            if(stateEl){stateEl.textContent='sem resposta';}
          });
          setSummary('error','Erro ao atualizar status');
        }
      }

      function resetLoading(){
        grid.querySelectorAll('.status-item').forEach(el=>{
          el.classList.remove('is-online','is-offline');
          el.classList.add('is-loading');
          const stateEl=el.querySelector('[data-state]');
          if(stateEl){stateEl.textContent='verificando...';}
        });
        setSummary('sync','Sincronizando...');
      }

      btn?.addEventListener('click',()=>{
        resetLoading();
        check();
      });

      resetLoading();
      check();
    })();
  </script>
@endsection
