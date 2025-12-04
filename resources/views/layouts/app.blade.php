<!DOCTYPE html>


<html lang="pt-BR">


<head>


    <meta charset="utf-8">


    <meta name="viewport" content="width=device-width, initial-scale=1">


    <meta name="csrf-token" content="{{ csrf_token() }}">


    <title>@yield('title', config('app.name'))</title>


    <link rel="icon" href="{{ asset('favicon.ico') }}">


    <link rel="preconnect" href="https://fonts.googleapis.com">


    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>


    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&display=swap" rel="stylesheet">


    <link rel="stylesheet" href="{{ asset('css/swiper.min.css') }}">


    <link rel="stylesheet" href="{{ asset('css/slick.css') }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">


    <link rel="stylesheet" href="{{ asset('css/mobile.css') }}">


    <style>


        body { padding-top: 110px; }


        @media (max-width: 768px) {


            body { padding-top: 140px; }


        }


        .logout-link {


            background: none;


            border: 0;


            color: inherit;


            cursor: pointer;


            font: inherit;


            padding: 0;


            text-transform: inherit;


        }


        .cpMenu form { margin: 0; }


    </style>


    @stack('styles')


</head>


<body class="{{ $bodyClass ?? (request()->routeIs('home') ? 'home-page' : 'inner-page') }}">


    @php($player = session('player'))


    <div class="topPanel">


        <div class="topPanel_Wrapper flex-s">


            <div class="btn buttonDrop" data-class="topPanel-left">


                <span></span>


                <span></span>


                <span></span>


            </div>


            <div class="topPanel-left">


                <a href="{{ route('home') }}" class="mini-logo bright">


                    <img src="{{ asset('images/logo-mini.png') }}" alt="{{ config('app.name') }}">


                </a>


                <ul class="menu">


                    <li><a href="{{ route('home') }}">Início</a></li>


                    <li><a href="{{ route('news') }}">Notícias</a></li>


                    <li><a href="{{ route('rankings') }}">Rankings</a></li>


                    <li class="dropMenu">


                        <a data-class="menu-download" class="menu-a">Download</a>


                        <ul class="dropDown-menu menu-download">


                            <li><a href="{{ route('downloads') }}">Cliente</a></li>


                            <li><a href="{{ route('downloads') }}#drivers">Drivers</a></li>


                            <li><a href="{{ route('status') }}">Status</a></li>


                        </ul>


                    </li>


                    <li><a href="{{ route('donations.index') }}">Doações</a></li>


                    <li><a href="{{ route('store.index') }}">Loja</a></li>


                    @unless($player)


                        <li><a href="#modal-register" class="open_modal">Registrar</a></li>


                    @endunless


                </ul>


            </div>


            <div class="topPanel-right">


                @if(!$player)


                    <div class="log">


                        <a href="#modal-login" class="flex-c sign-up open_modal">Entrar <img src="{{ asset('images/ava.png') }}" alt="Avatar"></a>


                    </div>


                @else


                    <div class="log">


                        <a href="{{ route('player.account') }}" class="flex-c sign-up menu-a" data-class="playerMenu">


                            <span class="nickname">{{ $player['UserName'] ?? $player['ID'] }}</span>


                            <img src="{{ asset('images/ava1.png') }}" alt="Avatar">


                        </a>


                        <div class="cpMenu dropDown-menu playerMenu">


                            <ul>


                                <li><a href="{{ route('player.account') }}">Minha Conta</a></li>


                                <li><a href="{{ route('donations.orders.history') }}">Doações</a></li>


                                <li class="logout">


                                    <form method="POST" action="{{ route('player.logout') }}">


                                        @csrf


                                        <button type="submit" class="logout-link">Sair</button>


                                    </form>


                                </li>


                            </ul>


                        </div>


                    </div>


                @endif


            </div>


        </div>


    </div>





    <div class="fastButtons">


        <a href="{{ route('news') }}" class="fEvent">


            <img src="{{ asset('images/event-icon.png') }}" alt="Notícias">


            <p>Notícias</p>


        </a>


        <a href="{{ route('status') }}" class="fForum">


            <img src="{{ asset('images/forum-icon.png') }}" alt="Status">


            <p>Status</p>


        </a>


        <a href="{{ route('store.index') }}" class="fShop">


            <img src="{{ asset('images/shop-icon.png') }}" alt="Loja">


            <p>Loja</p>


        </a>


    </div>





    @yield('pre-content')





    @hasSection('hero')


        <div class="container">


            <header>


                @yield('hero')


            </header>


        </div>


    @endif





    <main class="siteContent">


        @if(View::hasSection('fullWidth'))


            @yield('content')


        @else


            <div class="container">


                @yield('content')


            </div>


        @endif


    </main>





    <footer>


        <div class="container">


            <div class="footerMenu flex">


                <div class="footerMenuBlock">


                    <h4>Navegação rápida</h4>


                    <ul>


                        <li><a href="{{ route('home') }}">Início</a></li>


                        <li><a href="{{ route('downloads') }}">Download</a></li>


                        <li><a href="{{ route('store.index') }}">Loja</a></li>


                        <li><a href="{{ route('rankings') }}">Rankings</a></li>


                        <li><a href="{{ route('news') }}">Notícias</a></li>


                    </ul>


                </div>


                <div class="footerMenuBlock">


                    <h4>Suporte</h4>


                    <ul>


                        <li><a href="{{ route('status') }}">Status dos servidores</a></li>


                        <li><a href="{{ route('donations.index') }}">Pacotes de doação</a></li>


                        <li><a href="{{ route('register') }}">Criar conta</a></li>


                    </ul>


                </div>


                <div class="footerMenuBlock">


                    <h4>Comunidade</h4>


                    <ul>


                        <li><a href="{{ config('brand.facebook', '#') }}" target="_blank" rel="noopener">Facebook</a></li>


                        <li><a href="{{ config('brand.discord', '#') }}" target="_blank" rel="noopener">Discord</a></li>


                        <li><a href="mailto:{{ config('mail.from.address') }}">Contato</a></li>


                    </ul>


                </div>


                <div class="footerButtons flex-c">


                    <div class="langBlock">


                        <select>


                            <option>Português</option>


                            <option>English</option>


                        </select>


                    </div>


                    <div class="socBlock flex-c">


                        <span>{{ config('app.name') }}</span>


                    </div>


                </div>


            </div>


            <div class="copyright">&copy; {{ date('Y') }} {{ config('app.name') }}. Todos os direitos reservados.</div>


        </div>


    </footer>





    <div id="overlay"></div>





    <div id="modal-login" class="modal_div">


        <div class="modal_close"></div>


        <h1>Entrar</h1>


        <div class="modal-v">


            <form class="modalForm" method="POST" action="{{ route('player.login.submit') }}">


                @csrf


                <div class="formGroup">


                    <span class="formGroup-name">Servidor</span>


                    <select disabled>


                        <option>{{ config('app.name') }}</option>


                    </select>


                </div>


                <div class="formGroup">


                    <span class="formGroup-name">Usuário</span>


                    <input type="text" name="ID" value="{{ old('ID') }}" required>


                    @error('ID')<small class="form-error">{{ $message }}</small>@enderror


                </div>


                <div class="formGroup">


                    <span class="formGroup-name">Senha</span>


                    <input type="password" name="Password" required>


                    @error('Password')<small class="form-error">{{ $message }}</small>@enderror


                </div>


                <div class="flex-s-c formGroup-button">


                    <div class="formLinks">


                        <p><a href="{{ route('register') }}" class="lost-pass">Precisa de ajuda?</a></p>


                        <a href="#modal-register" class="signUp open_modal">Criar conta</a>


                    </div>


                    <button class="button-red" type="submit">Entrar</button>


                </div>


            </form>


        </div>


    </div>





    <div id="modal-register" class="modal_div">


        <div class="modal_close"></div>


        <h1>Criar Conta</h1>


        <div class="modal-v">


            <form class="modalForm" method="POST" action="{{ route('register.submit') }}">


                @csrf


                <div class="formGroup">


                    <span class="formGroup-name">Usuário</span>


                    <input type="text" name="id" value="{{ old('id') }}" required>


                    @error('id')<small class="form-error">{{ $message }}</small>@enderror


                </div>


                <div class="formGroup">


                    <span class="formGroup-name">Nome completo</span>


                    <input type="text" name="name" value="{{ old('name') }}" required>


                    @error('name')<small class="form-error">{{ $message }}</small>@enderror


                </div>


                <div class="formGroup">


                    <span class="formGroup-name">E-mail</span>


                    <input type="email" name="email" value="{{ old('email') }}" required>


                    @error('email')<small class="form-error">{{ $message }}</small>@enderror


                </div>


                <div class="formGroup">


                    <span class="formGroup-name">Senha</span>


                    <input type="password" name="password" required>


                    @error('password')<small class="form-error">{{ $message }}</small>@enderror


                </div>


                <div class="formGroup">


                    <span class="formGroup-name">Confirmar senha</span>


                    <input type="password" name="password_confirmation" required>


                </div>


                <div class="formGroup">


                    <span class="formGroup-name">Código de referência (opcional)</span>


                    <input type="text" name="refercode" value="{{ old('refercode') }}">


                </div>


                @if(session('error') && (old('id') || old('email')))


                    <div class="form-error">{{ session('error') }}</div>


                @endif


                <div class="flex-s-c formGroup-button">


                    <div class="formLinks">


                        <p><a href="{{ route('player.login') }}" class="lost-pass">Já tem conta?</a></p>


                        <a href="#modal-login" class="signUp open_modal">Entrar</a>


                    </div>


                    <button class="button-red" type="submit">Registrar</button>


                </div>


            </form>


        </div>


    </div>





    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    @includeIf('partials.toasts')





    <script>


        window.Laravel = { csrfToken: '{{ csrf_token() }}' };


    </script>


    <script src="{{ asset('js/jquery-2.1.4.min.js') }}"></script>


    <script src="{{ asset('js/swiper.min.js') }}"></script>


    <script src="{{ asset('js/slick.min.js') }}"></script>


    <script src="{{ asset('js/global.js') }}"></script>


    @stack('scripts')


    @php($forceLoginModal = session()->pull('showLoginModal', false))


    @php($openLoginModal = (bool)($forceLoginModal || old('ID') || $errors->has('ID') || $errors->has('Password')))


    @php($openRegisterModal = (bool)(old('id') || old('email') || $errors->has('id') || $errors->has('email') || $errors->has('password')))


    @if($openLoginModal || $openRegisterModal)


        <script>


            document.addEventListener('DOMContentLoaded', function () {


                @if($openLoginModal)


                    var triggerLogin = document.querySelector('.open_modal[href="#modal-login"]');


                    if (triggerLogin) { triggerLogin.dispatchEvent(new Event('click', { bubbles: true, cancelable: true })); }


                @endif


                @if(!$openLoginModal && $openRegisterModal)


                    var triggerRegister = document.querySelector('.open_modal[href="#modal-register"]');


                    if (triggerRegister) { triggerRegister.dispatchEvent(new Event('click', { bubbles: true, cancelable: true })); }


                @endif


            });


        </script>


    @endif


</body>


</html>


