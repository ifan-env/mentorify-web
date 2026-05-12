<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Supported UI locales (no URL prefix — session + cookie only)
    |--------------------------------------------------------------------------
    */
    'supported' => ['id', 'en'],

    /*
    |--------------------------------------------------------------------------
    | Persist locale for guests across sessions / tab restarts
    |--------------------------------------------------------------------------
    */
    'cookie_name' => 'mentorify_locale',

    'cookie_minutes' => (int) env('LOCALE_COOKIE_MINUTES', 60 * 24 * 365),

    'cookie_domain' => env('SESSION_DOMAIN'),

];
