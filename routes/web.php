<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use App\Models\News;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminNewsController;
use App\Http\Controllers\AdminNewsCategoryController;
use App\Http\Controllers\AdminDonationPackageController;
use App\Http\Controllers\AdminStoreCategoryController;
use App\Http\Controllers\AdminStoreItemController;
use App\Http\Controllers\PlayerAuthController;
use App\Http\Controllers\PlayerRegisterController;
use App\Http\Controllers\AdminHeroSlideController;
use App\Http\Controllers\AccountVerificationController;
use App\Http\Controllers\RankingsController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\DonationCheckoutController;
use App\Http\Controllers\PagHiperWebhookController;
use App\Http\Controllers\InfinityPayCheckoutController;
use App\Http\Controllers\InfinityPayWebhookController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\StoreCartController;
use App\Http\Controllers\StoreCheckoutController;

Route::get('/', function () {
    $news = News::query()
        ->where('status', 'published')
        ->orderByDesc('published_at')
        ->orderByDesc('created_at')
        ->limit(3)
        ->get();

    $classes = [
        ['code' => 'gu', 'name' => 'Guerreiro (GU)', 'for' => 790, 'des' => 110, 'int' => 70, 'role' => 'Melee / Tank'],
        ['code' => 'du', 'name' => 'Duelista (DU)', 'for' => 60, 'des' => 80, 'int' => 10, 'role' => 'Melee / DPS'],
        ['code' => 'ma', 'name' => 'Mago (MA)', 'for' => 10, 'des' => 30, 'int' => 100, 'role' => 'Ranged / DPS'],
        ['code' => 'aa', 'name' => 'Arqueiro Arcano (AA)', 'for' => 20, 'des' => 40, 'int' => 90, 'role' => 'Ranged / Support'],
        ['code' => 'ga', 'name' => 'Guardião Arcano (GA)', 'for' => 80, 'des' => 30, 'int' => 40, 'role' => 'Tank / Support'],
        ['code' => 'ea', 'name' => 'Espadachim Arcano (EA)', 'for' => 55, 'des' => 70, 'int' => 50, 'role' => 'Melee / Hybrid'],
        ['code' => 'at', 'name' => 'Atirador Arcano (AT)', 'for' => 35, 'des' => 95, 'int' => 40, 'role' => 'Ranged / DPS'],
        ['code' => 'gl', 'name' => 'Gladiador (GL)', 'for' => 85, 'des' => 50, 'int' => 20, 'role' => 'Melee / DPS'],
        ['code' => 'dm', 'name' => 'Dark Mage (MN)', 'for' => 15, 'des' => 25, 'int' => 95, 'role' => 'Ranged / DPS'],
    ];

    $heroImageOverrides = ['dm' => 'mn'];
    $defaultHeroImage = asset('images/slider-hero.png');
    $classes = array_map(function ($class) use ($heroImageOverrides, $defaultHeroImage) {
        $heroCode = $heroImageOverrides[$class['code']] ?? $class['code'];
        $relativePath = 'images/characters/' . $heroCode . '.png';
        $class['hero_image'] = File::exists(public_path($relativePath))
            ? asset($relativePath)
            : $defaultHeroImage;
        return $class;
    }, $classes);

    // Prefer DB slides (active), then public/uploads/hero, else news images
    $heroImages = \App\Models\HeroSlide::query()
        ->where('is_active', true)
        ->orderByDesc('sort_order')
        ->orderByDesc('created_at')
        ->limit(5)
        ->get(['image'])
        ->map(fn ($s) => asset($s->image));

    if ($heroImages->isEmpty()) {
        try {
            $heroDir = public_path('uploads/hero');
            if (File::isDirectory($heroDir)) {
                $heroImages = collect(File::files($heroDir))
                    ->filter(function ($f) {
                        return in_array(strtolower($f->getExtension()), ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg']);
                    })
                    ->sortByDesc(function ($f) {
                        return $f->getMTime();
                    })
                    ->take(5)
                    ->map(function ($f) {
                        return asset('uploads/hero/' . $f->getFilename());
                    })
                    ->values();
            }
        } catch (\Throwable $e) {
        }
    }

    if ($heroImages->isEmpty()) {
        $heroImages = $news->whereNotNull('image')->take(5)->map(function ($n) {
            return asset($n->image);
        })->values();
    }

    return view('home', compact('news', 'classes', 'heroImages'));
})->name('home');

Route::view('/downloads', 'downloads')->name('downloads');
Route::get('/registro', [PlayerRegisterController::class, 'show'])->name('register');
Route::post('/registro', [PlayerRegisterController::class, 'submit'])->name('register.submit');
Route::get('/rankings', [RankingsController::class, 'index'])->name('rankings');
Route::get('/status', [StatusController::class, 'index'])->name('status');
Route::get('/status/check', [StatusController::class, 'check'])->name('status.check');
Route::get('/doacao', [DonationController::class, 'index'])->name('donations.index');

Route::middleware('player')->group(function () {
    Route::get('/conta/doacoes/checkout/{slug}', [DonationCheckoutController::class, 'show'])->name('donations.checkout.show');
    Route::post('/conta/doacoes/checkout/{slug}', [DonationCheckoutController::class, 'store'])->name('donations.checkout.store');
    Route::get('/conta/doacoes/infinity/{slug}', [InfinityPayCheckoutController::class, 'show'])->name('donations.infinity.show');
    Route::post('/conta/doacoes/infinity/{slug}', [InfinityPayCheckoutController::class, 'store'])->name('donations.infinity.store');
    Route::get('/conta/doacoes/historico', [DonationCheckoutController::class, 'history'])->name('donations.orders.history');
    Route::get('/conta/doacoes/pedido/{order}', [DonationCheckoutController::class, 'showOrder'])->name('donations.orders.show');
    Route::get('/conta/doacoes/pedido/{order}/status', [DonationCheckoutController::class, 'status'])->name('donations.orders.status');
});

Route::prefix('loja')->name('store.')->group(function () {
    Route::get('/', [StoreController::class, 'index'])->name('index');
    Route::post('/carrinho/{item}', [StoreCartController::class, 'store'])->name('cart.store');
    Route::put('/carrinho/{item}', [StoreCartController::class, 'update'])->name('cart.update');
    Route::delete('/carrinho/{item}', [StoreCartController::class, 'destroy'])->name('cart.destroy');
    Route::delete('/carrinho', [StoreCartController::class, 'clear'])->name('cart.clear');

    Route::middleware('player')->group(function () {
        Route::get('/checkout', [StoreCheckoutController::class, 'show'])->name('checkout.show');
        Route::post('/checkout', [StoreCheckoutController::class, 'store'])->name('checkout.store');
    });
});

Route::get('/pagamentos/infinity/retorno', [InfinityPayCheckoutController::class, 'redirect'])->name('donations.infinity.redirect');
Route::get('/noticias', [NewsController::class, 'index'])->name('news');
Route::get('/noticias/{slug}', [NewsController::class, 'show'])->name('news.show');
Route::get('/verificar-conta/{token}', [AccountVerificationController::class, 'verify'])->name('verify.account');
Route::post('/paghiper/notify', [PagHiperWebhookController::class, 'handle'])->name('paghiper.notify');

$infinityWebhook = config('infinitypay.webhook_route', '/pagamentos/infinity/webhook') ?: '/pagamentos/infinity/webhook';
if ($infinityWebhook[0] !== '/') {
    $infinityWebhook = '/' . ltrim($infinityWebhook, '/');
}
Route::post($infinityWebhook, [InfinityPayWebhookController::class, 'handle'])->name('infinitypay.webhook');

// Player auth
Route::get('/login', [PlayerAuthController::class, 'showLoginForm'])->name('player.login');
Route::post('/login', [PlayerAuthController::class, 'login'])->name('player.login.submit');
Route::post('/logout', [PlayerAuthController::class, 'logout'])->name('player.logout');

Route::get('/conta', function () {
    $player = session('player');
    if (!$player) {
        return redirect()->route('player.login');
    }

    // Pull fresh info
    $row = DB::connection('cabal')->selectOne(
        "SELECT TOP 1 [UserNum],[ID],[LoginTime],[LogoutTime],[AuthType],[PlayTime],[LastIp],[email],[UserName]
         FROM [Account].[dbo].[cabal_auth_table] WHERE [ID]=?",
        [$player['ID']]
    );

    $ecoin = 0;
    $forceGem = 0;
    $totalAlz = 0;

    if ($row && isset($row->UserNum)) {
        try {
            $cashConnection = config('donations.cash_connection', config('database.default'));
            $cashTable = config('donations.cash_table', 'CabalCash.dbo.CashAccount');
            $cashRow = DB::connection($cashConnection)
                ->table(DB::raw($cashTable))
                ->select('CashTotal')
                ->where('UserNum', $row->UserNum)
                ->first();
            if ($cashRow) {
                $ecoin = (int) ($cashRow->CashTotal ?? 0);
            }
        } catch (\Throwable $e) {
            $ecoin = 0;
        }

        try {
            $forceRow = DB::connection('sqlsrv')
                ->table('Server01.dbo.cabal_forcegem_table')
                ->select('ForcegemHave')
                ->where('UserNum', $row->UserNum)
                ->first();
            if ($forceRow) {
                $forceGem = (int) ($forceRow->ForcegemHave ?? 0);
            }
        } catch (\Throwable $e) {
            $forceGem = 0;
        }

        try {
            $alzRows = DB::connection('sqlsrv')
                ->table('Server01.dbo.cabal_character_table')
                ->select('Alz')
                ->whereRaw('CharacterIdx / 16 = ?', [$row->UserNum])
                ->get();
            if ($alzRows) {
                $totalAlz = $alzRows->sum('Alz');
            }
        } catch (\Throwable $e) {
            $totalAlz = 0;
        }
    }

    $alzTone = match (true) {
        $totalAlz < 999_999 => 'low',
        $totalAlz < 10_000_000 => 'medium',
        $totalAlz < 99_999_999 => 'rich',
        $totalAlz < 999_999_999 => 'high',
        $totalAlz < 10_000_000_000 => 'epic',
        default => 'legendary',
    };

    return view('player.account', [
        'player' => $player,
        'row' => $row,
        'ecoin' => $ecoin,
        'forceGem' => $forceGem,
        'totalAlz' => $totalAlz,
        'alzTone' => $alzTone,
    ]);
})->name('player.account')->middleware('player');

Route::get('/conta/personagens', function () {
    $player = session('player');
    if (!$player) {
        return redirect()->route('player.login')->withErrors(['auth' => 'Faça login para visualizar os personagens.']);
    }

    $userNum = (int) data_get($player, 'UserNum', 0);
    if ($userNum === 0) {
        try {
            $authRow = DB::connection('cabal')->selectOne(
                "SELECT TOP 1 [UserNum] FROM [Account].[dbo].[cabal_auth_table] WHERE [ID]=?",
                [data_get($player, 'ID')]
            );
            if ($authRow && isset($authRow->UserNum)) {
                $userNum = (int) $authRow->UserNum;
            }
        } catch (\Throwable $e) {
            $userNum = 0;
        }
    }

    if ($userNum === 0) {
        return redirect()->route('player.account')->withErrors(['auth' => 'Não foi possível localizar a conta para listar personagens.']);
    }

    $formatPlaytime = function (int $minutes): string {
        $m = max(0, $minutes);
        $d = intdiv($m, 1440);
        $m -= $d * 1440;
        $h = intdiv($m, 60);
        $m -= $h * 60;
        return sprintf('%dd %02dh %02dm', $d, $h, $m);
    };

    $splitStyleBattle = function (int $style): int {
        $shiftNum = 0;
        $bitSize = 3;
        $addValue = 0;
        $battleStyleHigh = 23;
        if (($style & (1 << $battleStyleHigh)) !== 0) {
            $addValue = 8;
        }
        return (($style >> $shiftNum) & ((1 << $bitSize) - 1)) + $addValue;
    };

    $mapClass = function (int $battleStyle): array {
        $map = [
            1 => ['label' => 'Guerreiro (GU)', 'slug' => 'gu'],
            2 => ['label' => 'Duelista (DU)', 'slug' => 'du'],
            3 => ['label' => 'Mago (MA)', 'slug' => 'ma'],
            4 => ['label' => 'Arqueiro Arcano (AA)', 'slug' => 'aa'],
            5 => ['label' => 'Guardião Arcano (GA)', 'slug' => 'ga'],
            6 => ['label' => 'Espadachim Arcano (EA)', 'slug' => 'ea'],
            7 => ['label' => 'Gladiador (GL)', 'slug' => 'gl'],
            8 => ['label' => 'Force Gunner (FG)', 'slug' => 'fg'],
            9 => ['label' => 'Dark Mage (DM)', 'slug' => 'dm'],
        ];
        return $map[$battleStyle] ?? ['label' => 'Desconhecido', 'slug' => 'unknown'];
    };

    $fetchCharacters = function (string $connection) use ($userNum, $mapClass, $formatPlaytime, $splitStyleBattle) {
        try {
            $rows = DB::connection($connection)
                ->table('Server01.dbo.cabal_character_table')
                ->select('CharacterIdx', 'Name', 'LEV', 'Style', 'Nation', 'PlayTime', 'Alz', 'Login')
                ->whereRaw('CharacterIdx / 16 = ?', [$userNum])
                ->orderBy('CharacterIdx')
                ->limit(16)
                ->get();

            return $rows->map(function ($row) use ($mapClass, $formatPlaytime, $splitStyleBattle) {
                $playtime = (int) ($row->PlayTime ?? 0);
                $style = (int) ($row->Style ?? 0);
                $battleStyle = $splitStyleBattle($style);
                $classInfo = $mapClass($battleStyle);
                $nationCode = (int) ($row->Nation ?? 0);
                $nationName = match ($nationCode) {
                    1 => 'Capella',
                    2 => 'Procyon',
                    3 => 'GameMaster',
                    default => 'Neutro',
                };

                return [
                    'id' => (int) ($row->CharacterIdx ?? 0),
                    'name' => (string) ($row->Name ?? 'Sem nome'),
                    'level' => (int) ($row->LEV ?? 0),
                    'class' => $classInfo['label'],
                    'class_slug' => $classInfo['slug'],
                    'nation' => $nationName,
                    'playtime' => $formatPlaytime($playtime),
                    'alz' => (int) ($row->Alz ?? 0),
                    'online' => ((int) ($row->Login ?? 0)) === 1,
                    'style_raw' => $style,
                    'battle_style_id' => $battleStyle,
                ];
            });
        } catch (\Exception $e) {
            return collect();
        }
    };

    $characters = collect();
    foreach (['sqlsrv', 'cabal', 'default'] as $connection) {
        if ($characters->isEmpty()) {
            try {
                $characters = $fetchCharacters($connection);
            } catch (\Throwable $e) {
                continue;
            }
        }
    }

    $encodeId = function (int $id): string {
        $secret = config('app.key', 'secret');
        $payload = base_convert($id, 10, 36);
        $sig = substr(hash_hmac('sha256', $payload, $secret), 0, 4);
        return $payload . $sig;
    };

    $characters = $characters->map(function ($c) use ($encodeId) {
        $c['token'] = $encodeId($c['id']);
        return $c;
    });

    return view('player.characters', [
        'player' => $player,
        'characters' => $characters,
        'total_characters' => $characters->count(),
        'online_count' => $characters->where('online', true)->count(),
        'userNum' => $userNum,
    ]);
})->name('player.characters')->middleware('player');

Route::get('/conta/personagens/{token}/gerenciar', function (string $token) {
    $player = session('player');
    if (!$player) {
        return redirect()->route('player.login');
    }

    $secret = config('app.key', 'secret');
    $payload = substr($token, 0, -4);
    $sig = substr($token, -4);
    $id = null;
    if ($payload !== '' && $sig !== '') {
        $expected = substr(hash_hmac('sha256', $payload, $secret), 0, 4);
        if (hash_equals($expected, $sig)) {
            $id = (int) base_convert($payload, 36, 10);
        }
    }
    if (!$id) {
        return redirect()->route('player.characters')->withErrors(['char' => 'Identificador inválido.']);
    }

    $userNum = (int) data_get($player, 'UserNum', 0);

    $mapClass = function (?int $battleStyle): array {
        $style = $battleStyle ?? 0;
        $map = [
            1 => ['label' => 'Guerreiro (GU)', 'slug' => 'gu'],
            2 => ['label' => 'Duelista (DU)', 'slug' => 'du'],
            3 => ['label' => 'Mago (MA)', 'slug' => 'ma'],
            4 => ['label' => 'Arqueiro Arcano (AA)', 'slug' => 'aa'],
            5 => ['label' => 'Guardião Arcano (GA)', 'slug' => 'ga'],
            6 => ['label' => 'Espadachim Arcano (EA)', 'slug' => 'ea'],
            7 => ['label' => 'Gladiador (GL)', 'slug' => 'gl'],
            8 => ['label' => 'Force Gunner (FG)', 'slug' => 'fg'],
            9 => ['label' => 'Dark Mage (DM)', 'slug' => 'dm'],
        ];
        return $map[$style] ?? ['label' => 'Desconhecido', 'slug' => 'unknown'];
    };

    $splitStyleBattle = function (int $style): int {
        $battleStyleHigh = 23;
        $addValue = (($style & (1 << $battleStyleHigh)) !== 0) ? 8 : 0;
        $shiftNum = 0;
        $bitSize = 3;
        return (($style >> $shiftNum) & ((1 << $bitSize) - 1)) + $addValue;
    };

    $row = \DB::connection('sqlsrv')
        ->table('Server01.dbo.cabal_character_table')
        ->select('CharacterIdx', 'Name', 'LEV', 'Style', 'Nation', 'PlayTime', 'Alz', 'Login', 'STR', 'DEX', 'INT', 'PNT')
        ->where('CharacterIdx', $id)
        ->whereRaw('CharacterIdx / 16 = ?', [$userNum])
        ->first();

    if (!$row) {
        return redirect()->route('player.characters')->withErrors(['char' => 'Personagem não encontrado.']);
    }

    $battleStyle = $splitStyleBattle((int) ($row->Style ?? 0));
    $classInfo = $mapClass($battleStyle);
    $nationCode = (int) ($row->Nation ?? 0);
    $nationName = match ($nationCode) {
        1 => 'Capella',
        2 => 'Procyon',
        3 => 'GameMaster',
        default => 'Neutro',
    };

    $playtimeMinutes = (int) ($row->PlayTime ?? 0);
    $days = intdiv($playtimeMinutes, 1440);
    $hrs = intdiv($playtimeMinutes % 1440, 60);
    $mins = $playtimeMinutes % 60;
    $playtimeFormatted = sprintf('%dd %02dh %02dm', $days, $hrs, $mins);

    $character = [
        'id' => (int) $row->CharacterIdx,
        'token' => $token,
        'name' => (string) $row->Name,
        'level' => (int) $row->LEV,
        'class' => $classInfo['label'],
        'class_slug' => $classInfo['slug'],
        'nation' => $nationName,
        'nation_code' => $nationCode,
        'playtime' => $playtimeFormatted,
        'alz' => (int) ($row->Alz ?? 0),
        'online' => ((int) ($row->Login ?? 0)) === 1,
        'str' => (int) ($row->STR ?? 0),
        'dex' => (int) ($row->DEX ?? 0),
        'int' => (int) ($row->INT ?? 0),
        'pnt' => (int) ($row->PNT ?? 0),
    ];

    return view('player.manage-character', compact('character', 'player'));
})->name('player.characters.manage')->middleware('player');

// Distribuir pontos
Route::post('/conta/personagens/{token}/pontos', function (string $token, \Illuminate\Http\Request $request) {
    $player = session('player');
    abort_unless($player, 401);

    $secret = config('app.key', 'secret');
    $payload = substr($token, 0, -4);
    $sig = substr($token, -4);
    $id = null;
    if ($payload !== '' && $sig !== '') {
        $expected = substr(hash_hmac('sha256', $payload, $secret), 0, 4);
        if (hash_equals($expected, $sig)) {
            $id = (int) base_convert($payload, 36, 10);
        }
    }
    abort_unless($id, 404);

    $userNum = (int) data_get($player, 'UserNum', 0);

    $data = $request->validate([
        'add_str' => 'required|integer|min:0',
        'add_int' => 'required|integer|min:0',
        'add_dex' => 'required|integer|min:0',
    ]);
    $delta = $data['add_str'] + $data['add_int'] + $data['add_dex'];
    if ($delta <= 0) {
        return response()->json(['error' => 'Nenhum ponto para distribuir'], 422);
    }

    return \DB::connection('sqlsrv')->transaction(function () use ($id, $userNum, $data, $delta) {
        $row = \DB::connection('sqlsrv')
            ->table('Server01.dbo.cabal_character_table')
            ->lockForUpdate()
            ->where('CharacterIdx', $id)
            ->whereRaw('CharacterIdx / 16 = ?', [$userNum])
            ->first();

        if (!$row) {
            return response()->json(['error' => 'Personagem não encontrado'], 404);
        }
        if ((int) $row->Login !== 0) {
            return response()->json(['error' => 'Personagem precisa estar offline'], 422);
        }

        $pnt = (int) $row->PNT;
        if ($delta > $pnt) {
            return response()->json(['error' => 'Pontos insuficientes'], 422);
        }

        \DB::connection('sqlsrv')
            ->table('Server01.dbo.cabal_character_table')
            ->where('CharacterIdx', $id)
            ->update([
                'STR' => (int) $row->STR + $data['add_str'],
                'INT' => (int) $row->INT + $data['add_int'],
                'DEX' => (int) $row->DEX + $data['add_dex'],
                'PNT' => $pnt - $delta,
            ]);

        return response()->json([
            'str' => (int) $row->STR + $data['add_str'],
            'int' => (int) $row->INT + $data['add_int'],
            'dex' => (int) $row->DEX + $data['add_dex'],
            'pnt' => $pnt - $delta,
        ]);
    });
})->name('player.manage.points')->middleware('player');

// Troca de nação
Route::post('/conta/personagens/{token}/nacao', function (string $token, \Illuminate\Http\Request $request) {
    $player = session('player');
    abort_unless($player, 401);

    $secret = config('app.key', 'secret');
    $payload = substr($token, 0, -4);
    $sig = substr($token, -4);
    $id = null;
    if ($payload !== '' && $sig !== '') {
        $expected = substr(hash_hmac('sha256', $payload, $secret), 0, 4);
        if (hash_equals($expected, $sig)) {
            $id = (int) base_convert($payload, 36, 10);
        }
    }
    abort_unless($id, 404);

    $userNum = (int) data_get($player, 'UserNum', 0);

    $data = $request->validate([
        'target_nation' => 'required|integer|in:1,2',
    ]);
    $target = (int) $data['target_nation'];

    $character = \DB::connection('sqlsrv')
        ->table('Server01.dbo.cabal_character_table')
        ->lockForUpdate()
        ->where('CharacterIdx', $id)
        ->whereRaw('CharacterIdx / 16 = ?', [$userNum])
        ->first();

    if (!$character) {
        return response()->json(['error' => 'Personagem não encontrado.'], 404);
    }
    if ((int) $character->Login !== 0) {
        return response()->json(['error' => 'O personagem precisa estar offline.'], 422);
    }

    $currentNation = (int) ($character->Nation ?? 0);
    if ($currentNation === $target) {
        return response()->json(['error' => 'O personagem já está nessa nação.'], 422);
    }

    $cost = $currentNation === 0 ? 0 : 3000;

    if ($cost > 0) {
        $cashConnection = config('donations.cash_connection', config('database.default'));
        $cashTable = config('donations.cash_table', 'CabalCash.dbo.CashAccount');

        $cashRow = \DB::connection($cashConnection)
            ->table(\DB::raw($cashTable))
            ->select('*')
            ->where('UserNum', $userNum)
            ->lockForUpdate()
            ->first();

        $balance = (int) ($cashRow->CashTotal ?? $cashRow->Cash ?? 0);
        if ($balance < $cost) {
            return response()->json(['error' => 'eCoins insuficientes.'], 422);
        }

        $newCash = (int) ($cashRow->Cash ?? $balance) - $cost;
        \DB::connection($cashConnection)
            ->table(\DB::raw($cashTable))
            ->where('UserNum', $userNum)
            ->update(['Cash' => $newCash]);
    }

    \DB::connection('sqlsrv')
        ->table('Server01.dbo.cabal_character_table')
        ->where('CharacterIdx', $id)
        ->update(['Nation' => $target]);

    return response()->json([
        'nation' => $target,
        'cost' => $cost,
    ]);
})->name('player.manage.nation')->middleware('player');

// Deletar personagem
Route::post('/conta/personagens/{token}/deletar', function (string $token, \Illuminate\Http\Request $request) {
    $player = session('player');
    abort_unless($player, 401);

    $secret = config('app.key', 'secret');
    $payload = substr($token, 0, -4);
    $sig = substr($token, -4);
    $id = null;
    if ($payload !== '' && $sig !== '') {
        $expected = substr(hash_hmac('sha256', $payload, $secret), 0, 4);
        if (hash_equals($expected, $sig)) {
            $id = (int) base_convert($payload, 36, 10);
        }
    }
    abort_unless($id, 404);

    $userNum = (int) data_get($player, 'UserNum', 0);

    $data = $request->validate([
        'subpass' => 'required|digits_between:4,8',
    ]);

    // valida sub senha (Account.dbo.cabal_sub_password_table)
    $subOk = DB::connection('cabal')->selectOne(
        "SELECT CASE WHEN PWDCOMPARE(?, CharPassword) = 1 THEN 1 ELSE 0 END AS ok FROM Account.dbo.cabal_sub_password_table WHERE UserNum = ?",
        [$data['subpass'], $userNum]
    );
    if (!$subOk || (int) ($subOk->ok ?? 0) !== 1) {
        return response()->json(['error' => 'Subsenha inválida.'], 422);
    }

    return \DB::connection('sqlsrv')->transaction(function () use ($id, $userNum) {
        $character = \DB::connection('sqlsrv')
            ->table('Server01.dbo.cabal_character_table')
            ->lockForUpdate()
            ->where('CharacterIdx', $id)
            ->whereRaw('CharacterIdx / 16 = ?', [$userNum])
            ->first();

        if (!$character) {
            return response()->json(['error' => 'Personagem não encontrado.'], 404);
        }
        if ((int) $character->Login !== 0) {
            return response()->json(['error' => 'O personagem precisa estar offline para deletar.'], 422);
        }

        $forcegemRow = \DB::connection('sqlsrv')
            ->table('Server01.dbo.cabal_forcegem_table')
            ->select('ForcegemHave', 'Reserved1')
            ->where('UserNum', $userNum)
            ->first();
        $fg = (int) data_get($forcegemRow, 'ForcegemHave', 0);
        $fgXor = (int) data_get($forcegemRow, 'Reserved1', 0);

        try {
            \DB::connection('sqlsrv')
                ->statement('EXEC Server01.dbo.cabal_sp_delchar ?, ?, ?', [$id, $fg, $fgXor]);
        } catch (\Throwable $e) {
            \Log::error('Erro ao executar cabal_sp_delchar', [
                'char_id' => $id,
                'user_num' => $userNum,
                'fg' => $fg,
                'fg_xor' => $fgXor,
                'message' => $e->getMessage(),
            ]);
            return response()->json(['error' => 'Falha ao executar exclusão: ' . $e->getMessage()], 500);
        }

        return response()->json(['success' => true]);
    });
})->name('player.manage.delete')->middleware('player');

// Admin area
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware('admin')->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/slides', [AdminHeroSlideController::class, 'index'])->name('slides.index');
        Route::get('/slides/create', [AdminHeroSlideController::class, 'create'])->name('slides.create');
        Route::post('/slides', [AdminHeroSlideController::class, 'store'])->name('slides.store');
        Route::get('/slides/{slide}/edit', [AdminHeroSlideController::class, 'edit'])->name('slides.edit');
        Route::put('/slides/{slide}', [AdminHeroSlideController::class, 'update'])->name('slides.update');
        Route::delete('/slides/{slide}', [AdminHeroSlideController::class, 'destroy'])->name('slides.destroy');
        Route::post('/slides/{slide}/toggle', [AdminHeroSlideController::class, 'toggle'])->name('slides.toggle');
        Route::get('/news', [AdminNewsController::class, 'index'])->name('news.index');
        Route::get('/news/create', [AdminNewsController::class, 'create'])->name('news.create');
        Route::post('/news', [AdminNewsController::class, 'store'])->name('news.store');
        Route::get('/news/{news}/edit', [AdminNewsController::class, 'edit'])->name('news.edit');
        Route::put('/news/{news}', [AdminNewsController::class, 'update'])->name('news.update');
        Route::delete('/news/{news}', [AdminNewsController::class, 'destroy'])->name('news.destroy');
        Route::resource('news-categories', AdminNewsCategoryController::class)->except('show');
        Route::resource('donation-packages', AdminDonationPackageController::class)->except('show');
        Route::resource('store-categories', \App\Http\Controllers\AdminStoreCategoryController::class)->except('show');
        Route::resource('store-items', \App\Http\Controllers\AdminStoreItemController::class)->except('show');
    });
});
