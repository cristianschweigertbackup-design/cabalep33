@extends('layouts.app')

@section('title', 'Gerenciar Personagem')

@push('styles')
<style>
    .account-wrap {
        display: grid;
        grid-template-columns: 280px minmax(0, 1fr);
        gap: 22px;
        align-items: start;
    }
    @media (max-width: 1080px) { .account-wrap { grid-template-columns: 1fr; } }
    .manage-grid {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }
    .panel {
        background: linear-gradient(180deg, #1a100b, #0f0906);
        border: 1px solid rgba(255, 195, 120, .18);
        border-radius: 16px;
        box-shadow: 0 24px 48px rgba(0,0,0,.55);
        color: #ffe7c5;
    }
    .panel-header {
        padding: 16px 18px;
        border-bottom: 1px solid rgba(255,255,255,.05);
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
        color: #c5d3ff;
    }
    .panel-body { padding: 1px 18px 18px; }
    .char-summary {
        display: flex;
        gap: 18px;
        align-items: flex-start;
        flex-wrap: wrap;
    }
    .char-head {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 8px;
        flex-shrink: 0;
    }
    .char-info { flex: 1; display: grid; gap: 12px; }
    .char-portrait {
        width: 220px;
        max-width: 240px;
        border-radius: 14px;
        overflow: hidden;
        background: radial-gradient(circle at 40% 20%, rgba(104,123,255,.28), #0d1020);
        border: 1px solid rgba(255,255,255,.12);
        box-shadow: 0 14px 28px rgba(0,0,0,.45);
        flex-shrink: 0;
    }
    .char-portrait img { width: 100%; display: block; }
    .char-name { font-size: 1.5rem; margin: 0; text-align: center; }
    .char-meta { color: #c7cede; line-height: 1.4; font-size: .92rem; display: grid; gap: 8px 12px; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); }
    .char-meta small { display: block; color: #8ea0c7; text-transform: uppercase; letter-spacing: .08em; font-size: .7rem; margin-bottom: 2px; }
    .badge-nation {
        display: inline-flex;
        align-items: flex-start;
        gap: 8px;
        padding: 8px 12px;
        border-radius: 12px;
        background: rgba(255,255,255,.06);
        border: 1px solid rgba(255,255,255,.12);
        color: #e9ecf5;
    }
    .nation-icon { width: 26px; height: 26px; object-fit: contain; }
    .notice-offline {
        margin-top: 10px;
        padding: 10px 12px;
        background: rgba(255, 68, 68, .08);
        border: 1px solid rgba(255, 68, 68, .25);
        color: #ff8a8a;
        border-radius: 10px;
        font-size: .95rem;
    }
    .nation-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 14px;
        margin-top: 14px;
    }
    .nation-card {
        background: #191c2a;
        border: 1px solid rgba(255,255,255,.08);
        border-radius: 14px;
        padding: 14px;
        display: grid;
        gap: 12px;
        box-shadow: 0 18px 32px rgba(0,0,0,.4);
    }
    .nation-card img { width: 100%; max-height: 200px; object-fit: contain; display: block; }
    .nation-card h4 { margin: 0; color: #e9ecf5; }
    .nation-card p { margin: 0; color: #c3ccdd; font-size: .92rem; }
    .nation-bar {
        height: 10px;
        border-radius: 999px;
        background: linear-gradient(90deg, #4463ff 52%, #e04b3f 48%);
        margin: 8px 0 12px;
        position: relative;
        overflow: hidden;
    }
    .nation-bar::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg, #5f7dff 52%, #ff6b5f 48%);
        opacity: .5;
    }
    .nation-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
    .btn-nation {
        border: 1px solid rgba(255,255,255,.16);
        border-radius: 12px;
        padding: 12px 14px;
        /* usa as cores da barra de nação: azul para Capella, vermelho para Procyon */
        background: linear-gradient(135deg, rgba(68,99,255,.32), rgba(99,102,241,.45));
        color: #f8fbff;
        font-weight: 800;
        letter-spacing: .12em;
        text-transform: uppercase;
        font-size: .8rem;
        cursor: pointer;
        text-decoration: none;
        text-align: center;
        flex: 1;
        box-shadow: 0 8px 16px rgba(15,23,42,.35), inset 0 0 0 1px rgba(255,255,255,.08);
        transition: transform .15s ease, box-shadow .2s ease, border-color .2s ease, filter .2s ease;
        position: relative;
        overflow: hidden;
    }
    .btn-nation::after {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at 30% 30%, rgba(255,255,255,.18), transparent 55%);
        opacity: .7;
        pointer-events: none;
        transition: opacity .2s ease;
    }
    .btn-nation:hover:not(.disabled) {
        transform: translateY(-1px);
        box-shadow: 0 10px 18px rgba(59,130,246,.32), 0 0 12px rgba(124, 181, 255, .45);
        border-color: rgba(124,181,255,.65);
        filter: saturate(1.25);
    }
    .btn-nation.procyon {
        background: linear-gradient(135deg, rgba(224,75,63,.32), rgba(248,113,113,.45));
        box-shadow: 0 8px 16px rgba(80,20,20,.35), inset 0 0 0 1px rgba(255,255,255,.08);
    }
    .btn-nation.procyon:hover:not(.disabled) {
        box-shadow: 0 10px 18px rgba(248,113,113,.32), 0 0 12px rgba(255,140,140,.5);
        border-color: rgba(255,140,140,.7);
        filter: saturate(1.25);
    }
    .btn-nation.disabled {
        opacity: .55;
        pointer-events: none;
        background: #2a2d3a;
        border-color: rgba(255,255,255,.08);
        box-shadow: none;
    }
    .points-panel {
        border: 1px solid rgba(255,255,255,.1);
        border-radius: 12px;
        padding: 14px;
        background: rgba(9,12,20,.55);
        display: grid;
        gap: 12px;
    }
    .points-panel h4 { margin: 0; color: #ffe7c5; font-size: 1rem; letter-spacing: .08em; text-transform: uppercase; }
    .points-form { display: grid; gap: 8px; }
    .points-row {
        display: grid;
        grid-template-columns: 60px 1fr 60px;
        align-items: center;
        gap: 10px;
        font-size: .9rem;
        color: #e9ecf5;
        padding: 10px 12px;
        border: 1px solid rgba(255,255,255,.08);
        border-radius: 10px;
        background: rgba(255,255,255,.04);
    }
    .points-row input {
        width: 100%;
        border: 1px solid rgba(255,255,255,.15);
        border-radius: 8px;
        padding: 7px 8px;
        background: rgba(0,0,0,.35);
        color: #fff;
        text-align: right;
        appearance: textfield;
    }
    .points-row input::-webkit-outer-spin-button,
    .points-row input::-webkit-inner-spin-button {
        appearance: none;
        margin: 0;
    }
    .points-row span:first-child { font-weight: 700; letter-spacing: .08em; }
    .points-current {
        text-align: right;
        color: #cfd5ee;
        font-weight: 600;
    }
    .points-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        font-size: .9rem;
        color: #e9ecf5;
        flex-wrap: wrap;
    }
    .badge-remaining {
        display: inline-flex;
        align-items: center;
        padding: 6px 8px;
        border-radius: 8px;
        background: #2e3655;
        color: #e9ecf5;
        border: 1px solid rgba(255,255,255,.08);
        min-width: 70px;
        justify-content: center;
    }
    .btn-apply {
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 10px;
        padding: 12px 16px;
        background: linear-gradient(120deg, #2c8cf7, #1d4ed8);
        color: #f8fbff;
        font-weight: 800;
        letter-spacing: .1em;
        text-transform: uppercase;
        font-size: .82rem;
        cursor: pointer;
        box-shadow: 0 8px 18px rgba(29,78,216,.35);
        transition: transform .15s ease, box-shadow .15s ease;
    }
    .btn-apply:hover:not(:disabled) {
        transform: translateY(-1px);
        box-shadow: 0 12px 22px rgba(29,78,216,.4);
    }
    .btn-apply:disabled {
        opacity: .5;
        cursor: not-allowed;
        box-shadow: none;
    }
    .status-online { color: #6dff8b; text-shadow: 0 0 6px rgba(109,255,139,.55); }
    .status-offline { color: #ff6868; text-shadow: 0 0 6px rgba(255,104,104,.55); }
</style>
@endpush

@section('content')
<div class="account-wrap">
    @include('partials.account-sidebar', ['sidebarActive' => 'characters', 'playerSidebar' => $player])

    <div class="account-main">
        <div class="manage-grid">
            <div class="panel">
                <div class="panel-header">Gerenciamento de Personagem</div>
                <div class="panel-body">
                    <div class="char-summary">
                        <div class="char-head">
                            <h2 class="char-name">{{ $character['name'] }}</h2>
                            <div class="char-portrait">
                                <img src="{{ asset('images/characters/' . ($character['class_slug'] ?? 'unknown') . '.png') }}" alt="{{ $character['class'] }}">
                            </div>
                        </div>
                        <div class="char-info">
                            <div class="char-meta">
                                <div><small>Classe</small><span>{{ $character['class'] }}</span></div>
                                <div><small>Nação</small><span>{{ $character['nation'] }}</span></div>
                            <div><small>Status</small><span class="{{ $character['online'] ? 'status-online' : 'status-offline' }}">{{ $character['online'] ? 'Online' : 'Offline' }}</span></div>
                                <div><small>Alz</small><span>{{ number_format($character['alz'], 0, ',', '.') }}</span></div>
                                <div><small>Tempo de jogo</small><span>{{ $character['playtime'] }}</span></div>
                            </div>
                            <form class="points-panel" action="{{ route('player.manage.points', $character['token']) }}" method="POST" data-points-form>
                                @csrf
                                <h4>Sistema de Pontos de Status</h4>
                                <div class="points-form">
                                    <label class="points-row">
                                        <span>STR</span>
                                        <input type="number" name="add_str" min="0" max="{{ $character['pnt'] }}" value="0">
                                        <span class="points-current" data-current-str>{{ $character['str'] }}</span>
                                    </label>
                                    <label class="points-row">
                                        <span>INT</span>
                                        <input type="number" name="add_int" min="0" max="{{ $character['pnt'] }}" value="0">
                                        <span class="points-current" data-current-int>{{ $character['int'] }}</span>
                                    </label>
                                    <label class="points-row">
                                        <span>DEX</span>
                                        <input type="number" name="add_dex" min="0" max="{{ $character['pnt'] }}" value="0">
                                        <span class="points-current" data-current-dex>{{ $character['dex'] }}</span>
                                    </label>
                                </div>
                                <div class="points-footer">
                                    <span>Pontos restantes: <span class="badge-remaining" data-pnt-remaining>{{ $character['pnt'] }}</span></span>
                                    @if($character['online'] || $character['pnt'] <= 0)
                                        <span class="points-warning" data-points-warning style="color:#ff8a8a; font-size:.9rem;">
                                            {{ $character['online'] ? 'Desconecte o personagem para distribuir pontos.' : 'Sem pontos disponíveis para distribuir.' }}
                                        </span>
                                    @else
                                        <button class="btn-apply" type="submit">Distribuir</button>
                                        <span class="points-warning" data-points-warning style="display:none;"></span>
                                    @endif
                                </div>
                            </form>
                            
                        </div>
                    </div>
                </div>
            </div>

            <div class="panel">
                <div class="panel-header">Escolha sua Nação</div>
                <div class="panel-body" data-nation-url="{{ route('player.manage.nation', $character['token']) }}" data-cost="3000">
                    <p style="margin-top:0; color:#cdd5e7;">A guerra entre as nações exige que você escolha um lado. Se o personagem estiver Neutro (0), a troca é gratuita.</p>
                    <div class="nation-bar"></div>

                    <div class="nation-grid">
                        <div class="nation-card">
                            <h4>Capella</h4>
                            <img src="{{ asset('images/nation/capella.png') }}" alt="Capella">
                            <p>Ordem de protecao e disciplina. Ideal para defensores e estrategistas.</p>
                            <div class="nation-actions">
                                @if($character['online'])
                                    <span style="color:#ff8a8a;">Personagem precisa estar offline para trocar de nação.</span>
                                @else
                                    @php $capellaDisabled = $character['nation_code'] === 1; @endphp
                                    <button class="btn-nation {{ $capellaDisabled ? 'disabled' : '' }}" type="button" {{ $capellaDisabled ? 'disabled' : '' }} data-nation-target="1" data-nation-cost="{{ $character['nation_code'] === 0 ? 0 : 3000 }}">
                                        Escolher Capella {{ $character['nation_code'] === 0 ? '(Grátis)' : 'por 3.000 eCoins' }}
                                    </button>
                                @endif
                            </div>
                        </div>

                        <div class="nation-card">
                            <h4>Procyon</h4>
                            <img src="{{ asset('images/nation/procyon.png') }}" alt="Procyon">
                            <p>Forca ofensiva e ousadia. Perfeito para quem busca dominacao e ataque.</p>
                            <div class="nation-actions">
                                @if($character['online'])
                                    <span style="color:#ff8a8a;">Personagem precisa estar offline para trocar de nação.</span>
                                @else
                                    @php $procyonDisabled = $character['nation_code'] === 2; @endphp
                                    <button class="btn-nation procyon {{ $procyonDisabled ? 'disabled' : '' }}" type="button" {{ $procyonDisabled ? 'disabled' : '' }} data-nation-target="2" data-nation-cost="{{ $character['nation_code'] === 0 ? 0 : 3000 }}">
                                        Escolher Procyon {{ $character['nation_code'] === 0 ? '(Grátis)' : 'por 3.000 eCoins' }}
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const form = document.querySelector('[data-points-form]');
    if (!form) { return; }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        const url = form.getAttribute('action');
        const addStr = parseInt(form.querySelector('[name="add_str"]')?.value || '0', 10);
        const addInt = parseInt(form.querySelector('[name="add_int"]')?.value || '0', 10);
        const addDex = parseInt(form.querySelector('[name="add_dex"]')?.value || '0', 10);

        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ add_str: addStr, add_int: addInt, add_dex: addDex })
            });

            const raw = await response.text();
            const clean = raw.replace(/^\uFEFF/, '').trim();
            const data = clean ? JSON.parse(clean) : {};
            if (!response.ok) {
                throw new Error(data.error || 'Falha ao distribuir pontos.');
            }

            const curStr = document.querySelector('[data-current-str]');
            const curInt = document.querySelector('[data-current-int]');
            const curDex = document.querySelector('[data-current-dex]');
            const remaining = document.querySelector('[data-pnt-remaining]');
            if (curStr) { curStr.textContent = data.str; }
            if (curInt) { curInt.textContent = data.int; }
            if (curDex) { curDex.textContent = data.dex; }
            if (remaining) { remaining.textContent = data.pnt; }

            form.reset();

            Swal.fire({
                icon: 'success',
                title: 'Pontos atualizados',
                text: 'Distribuição aplicada com sucesso.',
                confirmButtonColor: '#2563eb'
            });

            if (data.pnt <= 0) {
                const btn = form.querySelector('.btn-apply');
                const warn = form.querySelector('[data-points-warning]');
                if (btn) { btn.style.display = 'none'; }
                if (warn) {
                    warn.style.display = '';
                    warn.textContent = 'Sem pontos disponíveis para distribuir.';
                }
            }
        } catch (err) {
            Swal.fire({
                icon: 'error',
                title: 'Erro',
                text: err.message || 'Não foi possível distribuir os pontos.'
            });
        }
    });

    // Troca de nação
    document.addEventListener('click', async (event) => {
        const btn = event.target.closest('[data-nation-target]');
        if (!btn) { return; }
        if (btn.classList.contains('disabled')) { return; }
        const target = parseInt(btn.getAttribute('data-nation-target'), 10);
        const cost = parseInt(btn.getAttribute('data-nation-cost') || '0', 10);
        const panel = btn.closest('[data-nation-url]');
        if (!panel) { return; }
        const url = panel.getAttribute('data-nation-url');

        const confirmText = cost > 0
            ? `Esta troca custará ${cost.toLocaleString('pt-BR')} eCoins e exige o personagem offline. Deseja continuar?`
            : 'Troca gratuita de nação (exige personagem offline). Deseja continuar?';

        const result = await Swal.fire({
            icon: 'question',
            title: 'Confirmar troca de nação',
            text: confirmText,
            showCancelButton: true,
            confirmButtonText: 'Sim, trocar',
            cancelButtonText: 'Cancelar',
            confirmButtonColor: '#2563eb',
            cancelButtonColor: '#ef4444'
        });
        if (!result.isConfirmed) { return; }

        try {
            const response = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ target_nation: target })
            });
            const raw = await response.text();
            const clean = raw.replace(/^\uFEFF/, '').trim();
            const data = clean ? JSON.parse(clean) : {};
            if (!response.ok) {
                throw new Error(data.error || 'Falha ao trocar de nação.');
            }

            await Swal.fire({
                icon: 'success',
                title: 'Nação atualizada!',
                text: cost > 0 ? 'eCoins debitados e nação alterada com sucesso.' : 'Nação alterada com sucesso.',
                confirmButtonColor: '#2563eb'
            });

            // Atualiza labels simples sem recarregar
            const nationLabels = document.querySelectorAll('.char-meta span');
            nationLabels.forEach((el) => {
                if (el.innerText === '{{ $character['nation'] }}') {
                    el.innerText = target === 1 ? 'Capella' : 'Procyon';
                }
            });

            // Força recarregar para consistência visual
            window.location.reload();
        } catch (err) {
            Swal.fire({
                icon: 'error',
                title: 'Erro',
                text: err.message || 'Não foi possível trocar de nação.'
            });
        }
    });
});
</script>
@endpush
