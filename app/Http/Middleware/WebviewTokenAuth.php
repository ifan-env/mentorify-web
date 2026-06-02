<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Sanctum\PersonalAccessToken;

class WebviewTokenAuth
{
    public function handle(Request $request, Closure $next)
    {
        // 1. Jika ada token dari Flutter, login-kan usernya secara instan
        if ($request->has('token') && !Auth::check()) {
            $accessToken = PersonalAccessToken::findToken($request->query('token'));
            if ($accessToken) {
                Auth::login($accessToken->tokenable);
            }
        }

        // 2. Tinggalkan "jejak" di session jika ini dibuka dari WebView mobile
        if ($request->has('is_webview')) {
            session(['is_webview' => true]);
        }

        return $next($request);
    }
}
