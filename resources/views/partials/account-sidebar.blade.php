@php
    $playerSidebar = $playerSidebar ?? session('player');
    $sidebarActive = $sidebarActive ?? '';
    $playerName = data_get($playerSidebar, 'ID', 'Visitante');

    $storeCategories = collect($storeCategories ?? []);
    if ($storeCategories->isEmpty()) {
        static $cachedStoreCategories = null;
        if ($cachedStoreCategories === null) {
            try {
                $cachedStoreCategories = \App\Models\StoreCategory::query()->orderBy('name')->get(['id','name','slug']);
            } catch (\Throwable) {
                $cachedStoreCategories = collect();
            }
        }
        $storeCategories = $cachedStoreCategories;
    }
    if ($storeCategories->isEmpty()) {
        try {
            $storeCategories = \App\Models\StoreItem::query()
                ->active()
                ->get()
                ->groupBy(function ($item) {
                    return $item->display_category_name ?? 'Colecionável';
                })
                ->map(function ($items, $name) {
                    return (object) [
                        'name' => $name,
                        'slug' => \Illuminate\Support\Str::slug($name) ?: 'categoria-' . intval(substr(crc32($name), 0, 7)),
                    ];
                })
                ->values();
        } catch (\Throwable) {
            $storeCategories = collect();
        }
    }

    $storeActiveCategory = $storeActiveCategory ?? '';
    $storeCategoryFilter = $storeCategoryFilter ?? [];
    $storeBaseQuery = array_filter([
        'search' => data_get($storeCategoryFilter, 'search', ''),
        'order'  => data_get($storeCategoryFilter, 'order', 'featured'),
    ], fn ($value) => !is_null($value) && $value !== '');

    $iconClasses = [
        'overview'   => 'fa-solid fa-gauge-high',
        'characters' => 'fa-solid fa-users',
        'donations'  => 'fa-solid fa-heart',
        'votes'      => 'fa-solid fa-vote-yea',
        'roulette'   => 'fa-solid fa-dice-six',
        'premium'    => 'fa-solid fa-crown',
        'time'       => 'fa-solid fa-hourglass-half',
    ];

    $links = [
        ['key' => 'overview',   'label' => 'Painel principal', 'href' => route('player.account')],
        ['key' => 'characters', 'label' => 'Personagens',      'href' => url('/conta/personagens')],
    ];

    $secondary = [
        ['key' => 'donations', 'label' => 'Doações',          'href' => route('donations.index')],
        ['key' => 'votes',     'label' => 'Votos',            'href' => url('/conta/votos')],
        ['key' => 'roulette',  'label' => 'Roleta da Sorte',  'href' => url('/eventos/roleta-da-sorte')],
        ['key' => 'premium',   'label' => 'Serviço Premium',  'href' => url('/servicos/premium')],
        ['key' => 'time',      'label' => 'Troca de Tempo',   'href' => url('/servicos/troca-tempo')],
    ];

    $palette = ['#f59e0b', '#38bdf8', '#10b981', '#ec4899', '#a855f7', '#f97316', '#22d3ee', '#f43f5e'];
    $colorFor = function ($slug) use ($palette) {
        $index = abs(crc32($slug ?: 'all')) % count($palette);
        return $palette[$index];
    };
@endphp

<aside class="player-sidebar">
    <div class="player-sidebar__glow"></div>
    <div class="player-sidebar__header">
        <div class="player-sidebar__avatar">
            <img src="{{ asset('images/ava1.png') }}" alt="Avatar">
            <span></span>
        </div>
        <div>
            <div class="player-sidebar__eyebrow">Bem-vindo</div>
            <h3>{{ $playerName }}</h3>
            <p class="text-muted small mb-0">Central do jogador</p>
        </div>
    </div>

    <div class="player-sidebar__section">
        <div class="player-sidebar__label">Navegação</div>
        @foreach($links as $link)
            <a href="{{ $link['href'] }}" class="player-sidebar__link {{ $sidebarActive === $link['key'] ? 'is-active' : '' }}">
                <span class="player-sidebar__icon"><i class="{{ $iconClasses[$link['key']] ?? '' }}"></i></span>
                <span>{{ $link['label'] }}</span>
                <span class="player-sidebar__arrow">→</span>
            </a>
        @endforeach
    </div>

    <div class="player-sidebar__section player-sidebar__section--store">
        <a href="#"
           class="player-sidebar__link player-sidebar__link--store"
           role="button"
           data-store-toggle="true"
           aria-expanded="{{ $sidebarActive === 'store' ? 'true' : 'false' }}">
            <span class="player-sidebar__icon"><i class="fa-solid fa-store"></i></span>
            <span>Loja</span>
            <span class="player-sidebar__chevron" aria-hidden="true">{{ $sidebarActive === 'store' ? '−' : '+' }}</span>
        </a>

        <div class="player-sidebar__chips {{ $sidebarActive === 'store' ? 'is-open' : '' }}"
             data-store-chips="true"
             data-store-open="{{ $sidebarActive === 'store' ? 'true' : 'false' }}"
             aria-hidden="{{ $sidebarActive === 'store' ? 'false' : 'true' }}">
            @php $allColor = $colorFor('all'); @endphp
            <a href="{{ route('store.index', $storeBaseQuery) }}"
               class="player-sidebar__chip {{ !$storeActiveCategory ? 'is-active' : '' }}"
               style="--chip-color: {{ $allColor }};">
                <span class="chip__icon"><i class="fa-solid fa-store"></i></span>
                <div>
                    <span>Todos os Itens</span>
                </div>
                <span class="player-sidebar__arrow">→</span>
            </a>

            @foreach($storeCategories as $category)
                @php
                    $categorySlug = $category->slug ?? '';
                    $query = $storeBaseQuery;
                    $query['category'] = $categorySlug;
                    $color = $colorFor($categorySlug);
                @endphp
                <a href="{{ route('store.index', $query) }}"
                   class="player-sidebar__chip {{ $storeActiveCategory === $categorySlug ? 'is-active' : '' }}"
                   style="--chip-color: {{ $color }};">
                    <span class="chip__icon"><i class="fa-solid fa-tags"></i></span>
                    <div>
                        <span>{{ $category->name ?? 'Categoria' }}</span>
                    </div>
                    <span class="player-sidebar__arrow">→</span>
                </a>
            @endforeach
        </div>
    </div>

    <div class="player-sidebar__section">
        <div class="player-sidebar__label">Eventos & Serviços</div>
        @foreach($secondary as $link)
            <a href="{{ $link['href'] }}" class="player-sidebar__link {{ $sidebarActive === $link['key'] ? 'is-active' : '' }}">
                <span class="player-sidebar__icon"><i class="{{ $iconClasses[$link['key']] ?? '' }}"></i></span>
                <span>{{ $link['label'] }}</span>
                <span class="player-sidebar__arrow">→</span>
            </a>
        @endforeach
    </div>

    <div class="player-sidebar__footer">
        @if($playerSidebar)
            <form method="POST" action="{{ route('player.logout') }}">
                @csrf
                <button type="submit" class="player-sidebar__btn">Sair</button>
            </form>
        @else
            <a href="{{ route('player.login') }}" class="player-sidebar__btn">Entrar</a>
        @endif
    </div>
</aside>

@once
    @push('styles')
        <style>
            .player-sidebar {
                position: relative;
                padding: 24px;
                background: linear-gradient(180deg, rgba(9, 6, 3, .95), rgba(15, 9, 4, .9));
                border-radius: 20px;
                border: 1px solid rgba(255, 184, 89, .25);
                box-shadow: 0 30px 70px rgba(0, 0, 0, .55);
                color: #fcedd9;
                overflow: hidden;
            }

            .player-sidebar__glow {
                position: absolute;
                inset: 0;
                background: radial-gradient(circle at 20% 20%, rgba(255, 184, 89, .25), transparent 50%),
                            radial-gradient(circle at 80% 0%, rgba(100, 181, 255, .2), transparent 45%);
                pointer-events: none;
                opacity: .6;
            }

            .player-sidebar > * { position: relative; z-index: 1; }

            .player-sidebar__header { display: flex; gap: 12px; align-items: center; margin-bottom: 18px; }
            .player-sidebar__avatar { width: 56px; height: 56px; border-radius: 16px; overflow: hidden; position: relative; }
            .player-sidebar__avatar img { width: 100%; height: 100%; object-fit: cover; }
            .player-sidebar__avatar span { position: absolute; bottom: 5px; right: 5px; width: 10px; height: 10px; border-radius: 50%; background: #22c55e; box-shadow: 0 0 0 3px rgba(8, 5, 3, .9), 0 0 10px rgba(34, 197, 94, .5); }
            .player-sidebar__eyebrow { text-transform: uppercase; letter-spacing: .24em; font-size: 10px; color: rgba(255, 207, 145, .7); margin-bottom: 2px; }
            .player-sidebar h3 { margin: 0; font-size: 20px; letter-spacing: .02em; }

            .player-sidebar__section { margin-bottom: 18px; }
            .player-sidebar__label { text-transform: uppercase; letter-spacing: .2em; font-size: 10px; color: #ffd7a8; margin-bottom: 12px; }
            .player-sidebar__link { display: grid; grid-template-columns: auto 1fr auto; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 12px; text-decoration: none; color: #ffe8cf; background: rgba(255, 255, 255, .02); border: 1px solid rgba(255, 255, 255, .08); transition: all .2s ease; margin-bottom: 6px; }
            .player-sidebar__link:hover, .player-sidebar__link.is-active { border-color: rgba(255, 184, 120, .4); background: linear-gradient(120deg, rgba(255, 184, 120, .2), rgba(58, 78, 176, .15)); color: #fff; }
            .player-sidebar__icon { width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center; color: #ffcf91; font-size: 16px; }
            .player-sidebar__icon i { font-size: 18px; }
            .player-sidebar__arrow { font-size: 12px; color: rgba(255, 255, 255, .6); }

            .player-sidebar__link--store { font-weight: 600; }
            .player-sidebar__chevron { font-size: 18px; transition: transform .2s ease; }

            .player-sidebar__chips {
                display: none;
                grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
                gap: 8px;
                margin-top: 10px;
            }
            .player-sidebar__chips.is-open { display: grid; }
            .player-sidebar__chip { display: grid; grid-template-columns: auto 1fr auto; align-items: center; gap: 10px; padding: 9px 10px; border-radius: 12px; text-decoration: none; color: #ffe8cf; border: 1px solid rgba(255, 255, 255, .08); background: rgba(255, 255, 255, .02); transition: all .2s ease; position: relative; }
            .player-sidebar__chip:hover, .player-sidebar__chip.is-active { border-color: color-mix(in srgb, var(--chip-color, #f59e0b) 40%, transparent); box-shadow: 0 10px 18px rgba(0, 0, 0, .35); color: #fff; transform: translateY(-1px); }
            .player-sidebar__chip strong { display: block; font-size: .95rem; }
            .player-sidebar__chip small { color: rgba(255, 230, 206, .75); }
            .chip__icon { width: 30px; height: 30px; border-radius: 8px; background: rgba(255, 255, 255, .04); color: var(--chip-color, #f59e0b); display: inline-flex; align-items: center; justify-content: center; font-weight: 700; }

            .player-sidebar__badge { padding: 3px 8px; border-radius: 999px; border: 1px solid rgba(255, 255, 255, .2); font-size: 10px; letter-spacing: .12em; text-transform: uppercase; background: rgba(255, 255, 255, .05); }
            .player-sidebar__footer { margin-top: 12px; }
            .player-sidebar__btn { width: 100%; padding: 10px 14px; border-radius: 12px; background: linear-gradient(120deg, #ff8a3c, #de3e1f); border: none; color: #fff; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; cursor: pointer; box-shadow: 0 12px 24px rgba(222, 62, 31, .35); transition: filter .2s ease; }
            .player-sidebar__btn:hover { filter: brightness(1.05); }

            @media (max-width: 1080px) {
                .player-sidebar { padding: 18px; }
            }
        </style>
    @endpush
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const button = document.querySelector('[data-store-toggle]');
                const chips = document.querySelector('[data-store-chips]');
                if (!button || !chips) { return; }
                const setState = function (open) {
                    chips.classList.toggle('is-open', open);
                    button.setAttribute('aria-expanded', open ? 'true' : 'false');
                    chips.setAttribute('aria-hidden', open ? 'false' : 'true');
                    button.querySelector('.player-sidebar__chevron').textContent = open ? '−' : '+';
                };
                const initial = chips.dataset.storeOpen === 'true';
                if (initial) { setState(true); }
                button.addEventListener('click', function () { setState(!chips.classList.contains('is-open')); });
            });
        </script>
    @endpush
@endonce
