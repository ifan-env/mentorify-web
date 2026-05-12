<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $supported = config('localization.supported', ['id', 'en']);
        $default = config('app.locale', 'id');

        $locale = null;

        if (Session::has('locale')) {
            $candidate = Session::get('locale');
            if (in_array($candidate, $supported, true)) {
                $locale = $candidate;
            }
        }

        if ($locale === null) {
            $cookieName = config('localization.cookie_name');
            $fromCookie = $cookieName ? $request->cookie($cookieName) : null;
            if (is_string($fromCookie) && in_array($fromCookie, $supported, true)) {
                $locale = $fromCookie;
                Session::put('locale', $locale);
            }
        }

        if ($locale === null) {
            $locale = in_array($default, $supported, true) ? $default : $supported[0];
        }

        App::setLocale($locale);

        return $next($request);
    }
}
