<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureUtf8
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        $type = $response->headers->get('Content-Type');
        if (!$type || str_starts_with(strtolower($type), 'text/html')) {
            $response->headers->set('Content-Type', 'text/html; charset=UTF-8');
        }

        return $response;
    }
}

