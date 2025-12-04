@extends('layouts.app')

@php($newsCollection = ($news ?? collect()))
@php($onlinePlayers = config('status.fake_online', '---'))

@section('title', config('app.name').' - Mundo Celestia')

@section('hero')
    <div class="ray"></div>
    <div class="rainbow"></div>
    <div class="sparks">
        <div class="spark_1"></div>
        <div class="spark_2"></div>
        <div class="spark_3"></div>
        <div class="spark_4 spark-big"></div>
        <div class="spark_5 spark-big"></div>
    </div>
    <div class="flame">
        <div class="flame_1"></div>
        <div class="flame_2"></div>
        <div class="flame_3"></div>
        <div class="flame_4"></div>
        <div class="flame_5"></div>
    </div>
    <div class="logo">
        <a href="{{ route('home') }}" class="bright"><img src="{{ asset('images/logo.png') }}" alt="{{ config('app.name') }}"></a>
    </div>
    <div class="onlineBlock">
        <p>Próxima missão de guerra</p>
        <span id="war-timer">00:00:00</span>
    </div>
    <div class="downloadBlock">
        <a href="{{ route('downloads') }}" class="download bright">DOWNLOAD <span>CLIENTE</span></a>
        <div class="downloadButtons flex-c-c">
            <a href="{{ route('downloads') }}" class="windows"><span>Windows</span></a>
            <a href="{{ route('register') }}" class="mac"><span>Registrar</span></a>
        </div>
    </div>
@endsection

@section('content')
    <div class="newsBlockContainer flex-s">
        <div class="newsBlockContainer-left">
            <div class="swiper-container swiper-news">
                <div class="swiper-wrapper">
                    @forelse($newsCollection as $item)
                        @php($image = $item->image ? asset($item->image) : asset('images/bg-fon.jpg'))
                        <div class="swiper-slide" style="background-image: url('{{ $image }}');">
                            <div class="sliderNewsBlock">
                                <span class="news-date">{{ optional($item->published_at ?? $item->created_at)->format('d/m/Y') }}</span>
                                <h3>{{ $item->title }}</h3>
                                <p>{{ \Illuminate\Support\Str::limit(strip_tags($item->excerpt ?? $item->content), 110) }}</p>
                                <a href="{{ route('news.show', $item->slug) }}" class="playButton" aria-label="Ler notícia"></a>
                            </div>
                        </div>
                    @empty
                        <div class="swiper-slide" style="background-image: url('{{ asset('images/bg-fon.jpg') }}');">
                            <div class="sliderNewsBlock">
                                <h3>Sem notícias ainda</h3>
                                <p>Publicaremos novidades em breve.</p>
                            </div>
                        </div>
                    @endforelse
                </div>
                <div class="swiperNews-nav">
                    <div class="swiper-pagination"></div>
                    <div class="swiper-button-next swiper-buttons"></div>
                    <div class="swiper-button-prev swiper-buttons"></div>
                </div>
            </div>
            <div class="socButtons flex-s">
                <a href="{{ config('brand.discord', '#') }}" class="discord flex-c" target="_blank" rel="noopener">
                    <div>
                        <p>Discord</p>
                        <span>Discussion Chat</span>
                    </div>
                </a>
                <a href="{{ config('brand.facebook', '#') }}" class="youtube flex-c" target="_blank" rel="noopener">
                    <div>
                        <p>Facebook</p>
                        <span>Novidades & Eventos</span>
                    </div>
                </a>
            </div>
        </div>
        <div class="newsBlockContainer-right">
            <div class="newsTitle">
                NEWS <a href="{{ route('news') }}" title="Todas as notícias"></a>
            </div>
            <a href="{{ route('status') }}" class="weeklyButton">
                <p>[ weekly status ]</p>
                <span>Verificar servidores</span>
            </a>
            <div class="news-list">
                @forelse($newsCollection as $item)
                    <a href="{{ route('news.show', $item->slug) }}" title="{{ $item->title }}">
                        <span class="news-type color-green">[ news ]</span>
                        <span class="news-title">{{ \Illuminate\Support\Str::limit($item->title, 32) }}</span>
                        <span class="news-date">{{ optional($item->published_at ?? $item->created_at)->format('d / m') }}</span>
                    </a>
                @empty
                    <p class="news-empty">Nenhuma notícia publicada ainda.</p>
                @endforelse
            </div>
            <a href="{{ route('news') }}" class="moreNews flex-c-c"><span>[ Mais notícias ]</span></a>
        </div>
    </div>

    <div class="sliderHero">
        <div class="container">
            <div class="slider-for hero-slider-for">
                @foreach($classes as $class)
                    <div class="sl-slide">
                        <div class="sl-hero"><img src="{{ $class['hero_image'] ?? asset('images/slider-hero.png') }}" alt="{{ $class['name'] }}"></div>
                        <div class="classInfo">
                            <h2>{{ $class['name'] }}</h2>
                            <h3>{{ $class['role'] }}</h3>
                            <div class="basicAbility basicAbility-h">
                                <h4>Atributos</h4>
                                <div class="abil green">
                                    <span class="bar" style="max-width: {{ $class['for'] }}%;">Força</span>
                                    <span class="abil-stat">{{ $class['for'] }}</span>
                                </div>
                                <div class="abil yellow">
                                    <span class="bar" style="max-width: {{ $class['des'] }}%;">Destreza</span>
                                    <span class="abil-stat">{{ $class['des'] }}</span>
                                </div>
                                <div class="abil red">
                                    <span class="bar" style="max-width: {{ $class['int'] }}%;">Inteligência</span>
                                    <span class="abil-stat">{{ $class['int'] }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="slider-nav hero-slider-nav">
                @foreach($classes as $class)
                    <div class="slick-slide"><img src="{{ asset('images/classes/' . $class['code'] . '.png') }}" alt="{{ $class['name'] }}"></div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="gameBlockCenter">
        <div class="container">
            <h2>Game <span>Center</span></h2>
            <div class="gameBlockContainer flex">
                <div class="gameBlock gameBlock-wiki">
                    <h3>Download</h3>
                    <p>Cliente e Patch</p>
                    <a href="{{ route('downloads') }}" class="go">Go</a>
                    <div class="game-icon"><img src="{{ asset('images/game-icon.png') }}" alt="Download"></div>
                </div>
                <div class="gameBlock gameBlock-media">
                    <h3>Cadastro</h3>
                    <p>Crie sua conta</p>
                    <a href="{{ route('register') }}" class="go">Go</a>
                    <div class="game-icon"><img src="{{ asset('images/game-icon.png') }}" alt="Registro"></div>
                </div>
                <div class="gameBlock gameBlock-premium">
                    <h3>Doações</h3>
                    <p>Pacotes exclusivos</p>
                    <a href="{{ route('donations.index') }}" class="go">Go</a>
                    <div class="game-icon"><img src="{{ asset('images/game-icon.png') }}" alt="Doações"></div>
                </div>
                <div class="gameBlock gameBlock-game">
                    <h3>Status</h3>
                    <p>Servidores</p>
                    <a href="{{ route('status') }}" class="go">Go</a>
                    <div class="game-icon"><img src="{{ asset('images/game-icon.png') }}" alt="Status"></div>
                </div>
                <div class="gameBlock gameBlock-about">
                    <h3>Histórico</h3>
                    <p>Pedidos de doação</p>
                    <a href="{{ route('donations.orders.history') }}" class="go">Go</a>
                    <div class="game-icon"><img src="{{ asset('images/game-icon.png') }}" alt="Histórico"></div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (() => {
        const initNewsSlider = () => {
            if (!window.Swiper) {
                return;
            }

            const container = document.querySelector('.swiper-news');
            if (!container || container.swiper) {
                return;
            }

            new Swiper(container, {
                loop: true,
                pagination: { el: '.swiper-pagination', clickable: true },
                navigation: {
                    nextEl: '.swiper-button-next',
                    prevEl: '.swiper-button-prev',
                },
                autoplay: { delay: 5000 },
            });
        };

        const initHeroSlider = () => {
            const hasSlick = Boolean(window.jQuery && jQuery.fn && typeof jQuery.fn.slick === 'function');
            const $heroFor = hasSlick ? jQuery('.hero-slider-for') : null;
            const $heroNav = hasSlick ? jQuery('.hero-slider-nav') : null;

            if (!(hasSlick && $heroFor && $heroFor.length && $heroNav && $heroNav.length)) {
                return;
            }

            if ($heroFor.hasClass('slick-initialized') || $heroNav.hasClass('slick-initialized')) {
                return;
            }

            $heroFor.slick({
                slidesToShow: 1,
                fade: true,
                arrows: false,
                autoplay: true,
                autoplaySpeed: 6000,
                asNavFor: '.hero-slider-nav',
            });

            $heroNav.slick({
                slidesToShow: 6,
                asNavFor: '.hero-slider-for',
                focusOnSelect: true,
                arrows: false,
                centerMode: true,
                responsive: [
                    { breakpoint: 992, settings: { slidesToShow: 4 } },
                    { breakpoint: 768, settings: { slidesToShow: 3 } },
                ],
            });
        };

        const initWarTimer = () => {
            const timerEl = document.getElementById('war-timer');
            if (!timerEl) {
                return;
            }

            const format = (value) => (value < 10 ? `0${value}` : `${value}`);

            const computeNextBoundary = (reference = new Date()) => {
                const next = new Date(reference);
                next.setMilliseconds(0);
                next.setSeconds(0);
                next.setMinutes(0);

                const hasPartialMinutes = reference.getMinutes() !== 0 || reference.getSeconds() !== 0 || reference.getMilliseconds() !== 0;
                if (hasPartialMinutes) {
                    next.setHours(next.getHours() + 1);
                }

                if (next.getHours() % 2 !== 0) {
                    next.setHours(next.getHours() + 1);
                }

                if (next <= reference) {
                    next.setHours(next.getHours() + 2);
                }

                return next.getTime();
            };

            let nextBoundary = computeNextBoundary();

            const updateTimer = () => {
                const now = Date.now();
                if (now >= nextBoundary) {
                    nextBoundary = computeNextBoundary(new Date(now));
                }

                const remaining = Math.max(0, nextBoundary - now);
                const hours = Math.floor(remaining / 3600000);
                const minutes = Math.floor((remaining % 3600000) / 60000);
                const seconds = Math.floor((remaining % 60000) / 1000);

                timerEl.textContent = `${format(hours)}:${format(minutes)}:${format(seconds)}`;
            };

            updateTimer();
            setInterval(updateTimer, 1000);
        };

        const bootstrap = () => {
            initNewsSlider();
            initHeroSlider();
            initWarTimer();
        };

        if (document.readyState === 'complete' || document.readyState === 'interactive') {
            bootstrap();
        } else {
            document.addEventListener('DOMContentLoaded', bootstrap);
        }
    })();
</script>
@endpush
