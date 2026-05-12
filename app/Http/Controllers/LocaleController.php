<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Session;

class LocaleController extends Controller
{
    public function switch(string $locale): RedirectResponse
    {
        $supported = config('localization.supported', ['id', 'en']);

        if (! in_array($locale, $supported, true)) {
            return redirect()->back();
        }

        Session::put('locale', $locale);

        $cookie = cookie(
            config('localization.cookie_name'),
            $locale,
            (int) config('localization.cookie_minutes', 525600),
            '/',
            config('localization.cookie_domain'),
            (bool) config('session.secure'),
            true,
            false,
            config('session.same_site') ?: 'lax',
        );

        return redirect()->back()->withCookie($cookie);
    }
}
