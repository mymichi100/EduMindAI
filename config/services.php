<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),

        // Google menolak (redirect_uri_mismatch) bila URI yang dikirim tidak
        // sama persis dengan yang terdaftar di Google Cloud Console. Karena itu
        // URI callback diturunkan dari APP_URL agar host dan port selalu sama
        // dengan URL aplikasi. GOOGLE_REDIRECT_URI tetap bisa dipakai untuk
        // menimpanya bila diperlukan (misalnya di belakang proxy).
        'redirect' => env('GOOGLE_REDIRECT_URI') ?: rtrim((string) env('APP_URL', 'http://localhost:8000'), '/').'/auth/google/callback',
    ],

    /*
    | Gemini API (Google AI Studio) — mesin AI utama EduMindAI.
    | Kunci hanya dibaca dari .env, tidak pernah ditulis di source code.
    | Bila kunci kosong, fitur AI menampilkan pesan ramah (bukan error 500).
    */
    'gemini' => [
        'key' => env('GEMINI_API_KEY'),
        // Model utama Mindy. Default flash-lite: terukur lebih cepat dan lebih
        // tersedia untuk tanya-jawab belajar; model lebih besar bisa dipilih
        // lewat GEMINI_MODEL bila kualitas lebih diprioritaskan.
        'model' => env('GEMINI_MODEL', 'gemini-3.5-flash-lite'),
        // Model cadangan saat model utama sibuk (429/5xx/timeout).
        'fallback_model' => env('GEMINI_FALLBACK_MODEL', 'gemini-3.1-flash-lite'),
        // Model ringan untuk chatbot publik di halaman Login/Register: lebih cepat
        // dan tetap memakai kunci serta base URL yang sama.
        'guest_model' => env('GEMINI_GUEST_MODEL', 'gemini-3.5-flash-lite'),
        'base_url' => env('GEMINI_BASE_URL', 'https://generativelanguage.googleapis.com'),
        // Batas eksekusi PHP di InfinityFree 60 detik. Satu request dapat mencoba
        // model utama lalu model cadangan (2 x timeout). 25 detik x 2 = 50 detik,
        // masih menyisakan waktu untuk boot, database, dan render.
        'timeout' => (int) env('GEMINI_TIMEOUT', 25),
        // Lama model sibuk dilewati sebelum dicoba lagi (detik).
        'cooldown' => (int) env('GEMINI_MODEL_COOLDOWN', 120),
    ],

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

];
