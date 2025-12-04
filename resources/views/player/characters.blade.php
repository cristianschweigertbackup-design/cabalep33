@extends('layouts.app')

@section('title', 'Personagens')

@push('styles')
<style>
    .account-wrap {
        display: grid;
        grid-template-columns: 280px minmax(0, 1fr);
        gap: 22px;
    }
    @media (max-width: 1080px) {
        .account-wrap { grid-template-columns: 1fr; }
    }
    .characters-hero {
        border-radius: 24px;
        border: 1px solid rgba(255, 195, 120, .18);
        background: radial-gradient(circle at top left, rgba(255, 195, 120, .12), rgba(7, 5, 3, .94));
        padding: 24px 26px;
        box-shadow: 0 26px 52px rgba(0, 0, 0, .5);
        color: #fff4e3;
        display: flex;
        justify-content: space-between;
        gap: 14px;
        align-items: center;
    }
    .characters-hero h1 {
        margin: 0 0 6px;
        font-size: 1.6rem;
        color: #fff7eb;
    }
    .characters-hero p { margin: 0; color: rgba(255, 239, 223, .85); }
    .characters-hero .pill {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 10px 14px;
        border-radius: 14px;
        border: 1px solid rgba(255, 195, 120, .35);
        background: rgba(0, 0, 0, .25);
        font-weight: 700;
        letter-spacing: .16em;
        text-transform: uppercase;
        color: #ffd79f;
        font-size: .75rem;
    }
    .characters-grid {
        margin-top: 18px;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 16px;
    }
    .character-card {
        border: 1px solid rgba(255,255,255,.35);
        border-radius: 10px;
        background: linear-gradient(180deg, rgba(14,10,7,.9), rgba(7,5,4,.95));
        color: #ffeede;
        box-shadow: 0 24px 48px rgba(0,0,0,.55);
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }
    .character-card__image {
        width: 100%;
        aspect-ratio: 4/3;
        background: rgba(0,0,0,.25);
        display: grid;
        place-items: center;
        border-bottom: 1px solid rgba(255,255,255,.12);
    }
    .character-card__image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .character-card__body {
        padding: 10px 12px;
        display: flex;
        flex-direction: column;
        gap: 4px;
    }
    .character-name { margin: 0; font-size: 1rem; color: #fff7eb; line-height: 1.2; }
    .character-class { font-size: .85rem; color: #cbd5e1; }
    .character-meta {
        display: flex;
        gap: 8px;
        margin-top: 4px;
        align-items: center;
        flex-wrap: wrap;
    }
    .meta-chip {
        border-radius: 4px;
        border: 1px solid rgba(255,255,255,.14);
        background: rgba(0,0,0,.25);
        padding: 2px 6px;
        display: inline-flex;
        gap: 4px;
        align-items: center;
        font-size: .7rem;
        color: #ffd9a3;
    }
    .meta-chip small {
        text-transform: uppercase;
        letter-spacing: .06em;
        font-size: .58rem;
        color: rgba(255, 233, 205, .7);
    }
    .meta-chip strong { color: #ffd9a3; font-size: .78rem; line-height: 1.1; }
    .status-online { color: #6dff8b; text-shadow: 0 0 6px rgba(109,255,139,.55); }
    .status-offline { color: #ff6868; text-shadow: 0 0 6px rgba(255,104,104,.55); }
    .character-card__actions {
        padding: 4px 6px 6px;
        display: grid;
        grid-template-columns: repeat(2, auto);
        justify-content: center;
        justify-items: center;
        gap: 6px;
    }
    .character-card__btn {
        border: none;
        min-width: 78px;
        width: 120px;
        height: 40px;
        padding: 0 6px;
        border-radius: 6px;
        text-transform: uppercase;
        letter-spacing: .1em;
        font-size: .68rem;
        font-weight: 700;
        cursor: pointer;
        color: #fff;
        transition: transform .15s ease, box-shadow .15s ease;
        border: 1px solid rgba(255,255,255,.18);
        box-shadow: 0 0 0 1px rgba(255,255,255,.12), 0 10px 24px rgba(0,0,0,.35);
    }
    .character-card__btn--manage {
        background: linear-gradient(135deg, #2f1c66, #4f2aa3);
        box-shadow: 0 0 10px rgba(79,42,163,.45), 0 12px 22px rgba(47,28,102,.25);
        color: #e5d7ff;
    }
.character-card__btn--remove { background: #691e1e; border-color: rgba(255, 68, 68, .7); box-shadow: 0 0 0 1px rgba(255, 68, 68, .25), 0 6px 14px rgba(0, 0, 0, .25); color: #ff4d4d; text-shadow: 0 0 6px rgba(255, 77, 77, .35); }
.character-card__btn:hover {
    transform: translateY(-1px);
}
    /* Modal subsenha */
    .subpass-popup.swal2-popup {
        background: #1a1f33;
        border: 1px solid rgba(124,181,255,.25);
        box-shadow: 0 20px 45px rgba(0,0,0,.65), 0 0 20px rgba(124,181,255,.2);
        border-radius: 16px;
        padding: 18px 20px 24px;
        width: min(420px, 90vw);
    }
    .subpass-modal { display:grid; gap:12px; color:#e7ecff; text-align:center; }
    .subpass-modal p { margin: 0; color: #cdd5f0; }
    .subpass-modal .subpass-charname { color:#ff734d; font-weight: 800; }
    .subpass-input {
        width:100%; height:40px;
        border:1px solid rgba(124,181,255,.5);
        border-radius:10px;
        background:rgba(8,11,24,.65);
        color:#e7ecff; text-align:center; font-weight:800; letter-spacing:.28em;
        box-shadow: inset 0 0 0 1px rgba(0,0,0,.4);
    }
    .subpass-keypad { display:grid; grid-template-columns:repeat(5,1fr); gap:8px; justify-items:center; }
    .subpass-key {
        padding:8px 0;
        border-radius:8px;
        border:1px solid rgba(255,255,255,.12);
        background: linear-gradient(145deg, #2e3555, #1d223a);
        color:#e7ecff; font-weight:800; font-size:0.95rem; text-shadow: none;
        cursor:pointer;
        box-shadow: none;
        transition: transform .1s ease, box-shadow .15s ease, border-color .15s ease;
        max-width: 64px;
        width: 100%;
    }
    .subpass-key:hover { border-color: rgba(124,181,255,.6); box-shadow: none; }
    .subpass-key:active { transform:translateY(1px); }
    .subpass-key.action-clear { background: linear-gradient(145deg, #8c692a, #6f521f); color:#fff7dc; }
    .subpass-popup .swal2-actions { gap: 10px; justify-content: center; }
    .subpass-popup .swal2-actions button {
        width: 120px;
        border-radius: 10px !important;
        background-image: none !important;
        box-shadow: none !important;
    }
    .subpass-confirm {
        background: #d12f2f !important;
        border: 1px solid rgba(255,120,120,.8) !important;
        box-shadow: 0 6px 12px rgba(209,47,47,.35) !important;
        color: #fff !important;
        text-transform: uppercase;
        letter-spacing: .08em;
        font-weight: 800;
        background-image: none !important;
    }
    .subpass-confirm:hover {
        box-shadow: 0 0 10px rgba(255,120,120,.45) !important;
        filter: saturate(1.05);
        border-color: rgba(255,180,180,.9) !important;
        box-shadow: 0 0 12px rgba(255,180,180,.7) !important;
    }
    .subpass-cancel {
        background: #3a4050 !important;
        border: 1px solid rgba(255,255,255,.18) !important;
        box-shadow: 0 5px 10px rgba(0,0,0,.25) !important;
        color: #e5e7eb !important;
        text-transform: uppercase;
        letter-spacing: .08em;
        font-weight: 700;
        background-image: none !important;
    }
    .subpass-cancel:hover {
        border-color: rgba(124,181,255,.8) !important;
        box-shadow: 0 0 10px rgba(124,181,255,.55) !important;
        filter: saturate(1.05);
    }
    /* Neutraliza heranças globais de button dentro do modal */
    .subpass-popup .swal2-actions button {
        background-image: none !important;
        box-shadow: none !important;
        height: 38px !important;
        min-height: 38px !important;
        padding: 10px 14px !important;
        font-family: inherit !important;
        letter-spacing: .04em !important;
        text-shadow: none !important;
        font-size: 0.9rem !important;
    }
    .characters-empty {
        border: 1px dashed rgba(255, 195, 120, .35);
        border-radius: 18px;
        padding: 22px;
        background: rgba(0,0,0,.3);
        color: #ffe9c7;
        text-align: center;
        margin-top: 14px;
    }
</style>
@endpush

@section('content')
    <div class="account-wrap">
        @include('partials.account-sidebar', ['sidebarActive' => 'characters', 'playerSidebar' => $player])

        <div class="account-main">
            <div class="characters-hero">
                <div>
                    <h1>Personagens</h1>
                    <p>Visualize os personagens vinculados á  sua conta.</p>
                </div>
            </div>

            @if($characters->isNotEmpty())
                <div class="characters-grid">
                    @foreach($characters as $char)
                        <article class="character-card">
                            <div class="character-card__image">
                                <img src="{{ asset('images/characters/' . ($char['class_slug'] ?? 'unknown') . '.png') }}" alt="{{ $char['class'] }}">
                            </div>
                            <div class="character-card__body">
                                <h3 class="character-name">{{ $char['name'] }}</h3>
                                <div class="character-class">{{ $char['class'] }}</div>
                                <div class="character-meta" style="flex-direction: column; gap: 6px; align-items: flex-start;">
                                    <div class="" style="width: 100%; justify-content: space-between;">
                                        <span>Nível:</span>
                                        <span>{{ $char["level"] }}</span>
                                    </div>
                                    <div class="" style="width: 100%; justify-content: space-between;">
                                        <span>Nação:</span>
                                        <span>{{ $char["nation"] }}</span>
                                    </div>
                                    <div class="" style="width: 100%; justify-content: space-between; border-color: transparent; background: rgba(0,0,0,.35);">
                                        <span>Login:</span>
                                        <span class="{{ $char['online'] ? 'status-online' : 'status-offline' }}">
                                            {{ $char['online'] ? 'Online' : 'Offline' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                                <div class="character-card__actions">
                                    <a href="{{ route('player.characters.manage', $char['token'] ?? '') }}" class="character-card__btn character-card__btn--manage" style="text-decoration:none; display:inline-flex; align-items:center; justify-content:center;">Gerenciar</a>
                                    <button type="button" class="character-card__btn character-card__btn--remove" data-delete-url="{{ route('player.manage.delete', $char['token'] ?? '') }}">Excluir</button>
                                </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="characters-empty">
                    Nenhum personagem encontrado para esta conta.
                </div>
            @endif
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
document.addEventListener('click', async (event) => {
    const btn = event.target.closest('[data-delete-url]');
    if (!btn) { return; }
    const url = btn.getAttribute('data-delete-url');
    const card = btn.closest('.character-card');
    const name = card ? card.querySelector('.character-name')?.textContent?.trim() : '';

    const digits = ['3','4','2','5','0','9','8','6','1','7']; // ordem fixa para lembrar o layout (2 linhas x 5 colunas)
    const keypadHtml = `
      <div class="subpass-modal">
        <p>Please enter your account's Sub Password in order to continue on character deletion.</p>
        <p>Character to be deleted<br><strong class="subpass-charname">${name || ''}</strong></p>
        <input class="subpass-input" type="password" maxlength="8" readonly />
        <div class="subpass-keypad">
          ${digits.map(d => `<button type="button" class="subpass-key" data-key="${d}">${d}</button>`).join('')}
        </div>
      </div>
    `;

    const result = await Swal.fire({
        html: keypadHtml,
        showCancelButton: true,
        showConfirmButton: true,
        confirmButtonText: 'Excluir',
        cancelButtonText: 'Cancelar',
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#4b5563',
        focusConfirm: false,
        customClass: {
            popup: 'subpass-popup',
            confirmButton: 'subpass-confirm',
            cancelButton: 'subpass-cancel'
        },
        backdrop: true,
        didOpen: (popup) => {
            const input = popup.querySelector('.subpass-input');
            const confirmBtn = popup.querySelector('.swal2-confirm');
            const keys = popup.querySelectorAll('.subpass-key');
            if (confirmBtn) confirmBtn.disabled = true;
            keys.forEach(k => {
                k.addEventListener('click', () => {
                    if (!input) return;
                    if ((input.value || '').length >= 8) return;
                    input.value = (input.value || '') + k.dataset.key;
                    if (confirmBtn) confirmBtn.disabled = (input.value.length < 4);
                });
            });
            // limpar/backspace no botão cancelar do keypad? usamos cancelar do swal; para limpar, clique no input
            if (input) {
                input.addEventListener('click', () => { input.value=''; if (confirmBtn) confirmBtn.disabled=true; });
            }
        },
        preConfirm: () => {
            const input = document.querySelector('.subpass-input');
            const val = input ? input.value : '';
            if (!val || val.length < 4) {
                Swal.showValidationMessage('Informe a subsenha.');
            }
            return val;
        }
    });
    if (!result.isConfirmed || !result.value) { return; }
    const subpass = result.value;

    try {
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ subpass })
        });
        const raw = await response.text();
        const clean = raw.replace(/^\uFEFF/, '').trim();
        const data = clean ? JSON.parse(clean) : {};
        if (!response.ok) {
            throw new Error(data.error || 'Falha ao excluir.');
        }

        if (card) {
            card.remove();
        }
        Swal.fire({
            icon: 'success',
            title: 'Personagem excluído',
            text: 'O personagem foi removido com sucesso.',
            confirmButtonColor: '#2563eb'
        });
    } catch (err) {
        Swal.fire({
            icon: 'error',
            title: 'Erro',
            text: err.message || 'Não foi possível excluir o personagem.'
        });
    }
});
</script>
@endpush
