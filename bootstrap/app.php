<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
            'player' => \App\Http\Middleware\PlayerAuth::class,
        ]);

        $middleware->validateCsrfTokens(except: [
            'paghiper/notify',
        ]);

        // Garantir cabeçalho UTF-8 nas páginas web
        $middleware->appendToGroup('web', \App\Http\Middleware\EnsureUtf8::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();


