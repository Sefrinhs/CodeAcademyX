<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | File ini adalah tempat kamu menyimpan kredensial untuk layanan pihak
    | ketiga seperti Mailgun, Postmark, AWS, dan juga Google OAuth, dll.
    |
    */

    'mailgun' => [
        'domain'   => env('MAILGUN_DOMAIN'),
        'secret'   => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme'   => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key'    => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    /*
    |--------------------------------------------------------------------------
    | GOOGLE OAUTH (Login dengan Google)
    |--------------------------------------------------------------------------
    */

    'google' => [
        'client_id'     => env('GOOGLE_CLIENT_ID'),      // dari Google Cloud
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),  // dari Google Cloud
        'redirect'      => env('GOOGLE_REDIRECT_URI', 'http://127.0.0.1:8000/auth/google/callback'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Kalau kamu punya service lain, bisa tambah di bawah ini
    |--------------------------------------------------------------------------
    */

];
