<?php

return [

    /*
    |--------------------------------------------------------------------------
    | MIDTRANS SERVER KEY
    |--------------------------------------------------------------------------
    |
    | Key rahasia untuk autentikasi ke API Midtrans.
    | Ambil dari Dashboard → Settings → Access Keys.
    |
    */

    'server_key' => env('MIDTRANS_SERVER_KEY', ''),

    /*
    |--------------------------------------------------------------------------
    | MIDTRANS CLIENT KEY
    |--------------------------------------------------------------------------
    |
    | Client Key digunakan untuk Snap JS (Frontend Checkout).
    |
    */

    'client_key' => env('MIDTRANS_CLIENT_KEY', ''),

    /*
    |--------------------------------------------------------------------------
    | PRODUCTION MODE
    |--------------------------------------------------------------------------
    |
    | false = Sandbox (Testing)
    | true  = Production (Live)
    |
    */

    'is_production' => env('MIDTRANS_IS_PRODUCTION', false),

    /*
    |--------------------------------------------------------------------------
    | IS SANITIZED
    |--------------------------------------------------------------------------
    |
    | Menjaga agar payload bebas dari karakter ilegal.
    |
    */

    'is_sanitized' => env('MIDTRANS_IS_SANITIZED', true),

    /*
    |--------------------------------------------------------------------------
    | 3DS (Three Domain Secure)
    |--------------------------------------------------------------------------
    |
    | Extra security untuk kartu kredit.
    |
    */

    'is_3ds' => env('MIDTRANS_IS_3DS', true),
];
