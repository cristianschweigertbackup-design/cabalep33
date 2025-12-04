<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class PlayerAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->session()->has('player')) {
            return redirect()
                ->route('home')
                ->with('error', 'Faca login para acessar.')
                ->with('showLoginModal', true);
        }

        return $next($request);
    }
}
