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
        'timeout' => (int) env('GEMINI_TIMEOUT', 45),
        // Lama model sibuk dilewati sebelum dicoba lagi (detik).
        'cooldown' => (int) env('GEMINI_MODEL_COOLDOWN', 120),
    ],

    /*
    | WhatsApp Cloud API (Meta). Token hanya dibaca dari .env dan tidak pernah
    | dikembalikan ke frontend. Bila token belum diisi, pengiriman ditandai gagal
    | dengan kode "not_configured" (bukan error 500).
    */
    'whatsapp' => [
        'token' => env('WHATSAPP_TOKEN'),
        'phone_number_id' => env('WHATSAPP_PHONE_NUMBER_ID'),
        'business_id' => env('WHATSAPP_BUSINESS_ACCOUNT_ID'),
        'verify_token' => env('WHATSAPP_VERIFY_TOKEN'),
        'app_secret' => env('WHATSAPP_APP_SECRET'),
        'graph_version' => env('WHATSAPP_GRAPH_VERSION', 'v26.0'),
        'base_url' => env('WHATSAPP_BASE_URL', 'https://graph.facebook.com'),
        'timeout' => (int) env('WHATSAPP_TIMEOUT', 20),

        // Pemeriksaan ringan token ke Graph API sebelum admin membalas.
        // Bisa dimatikan (mis. di lingkungan test) agar bebas panggilan jaringan.
        'health_check' => filter_var(env('WHATSAPP_HEALTH_CHECK', true), FILTER_VALIDATE_BOOL),

        // Balasan Gemini untuk WhatsApp dinonaktifkan sementara. Nilai ini
        // dipertahankan agar integrasi AI lain dan konfigurasi lama tetap aman.
        'ai_enabled' => filter_var(env('WHATSAPP_AI_ENABLED', false), FILTER_VALIDATE_BOOL),
        'ai_daily_limit' => (int) env('WHATSAPP_AI_DAILY_LIMIT', 100),

        // Auto-reply sederhana: dikirim satu kali per sesi percakapan.
        'auto_reply_enabled' => filter_var(env('WHATSAPP_AUTO_REPLY_ENABLED', true), FILTER_VALIDATE_BOOL),
        'auto_reply_message' => env('WHATSAPP_AUTO_REPLY_MESSAGE', "Terima kasih telah menghubungi Customer Service EduMindAI! 👋\n\nPesan Anda telah berhasil kami terima.\n\nMohon menunggu sebentar. Admin kami akan segera menghubungi Anda untuk membantu menjawab pertanyaan atau kebutuhan Anda.\n\nTerima kasih atas kesabaran dan kepercayaannya kepada EduMindAI. 😊"),
        'ai_hourly_limit_per_contact' => (int) env('WHATSAPP_AI_HOURLY_LIMIT', 20),

        // Nomor Customer Service publik untuk tombol WhatsApp di halaman
        // Customer. Berbeda dari phone_number_id (ID Cloud API). Bila kosong,
        // tombol tidak ditampilkan. Pesan pembuka diisi otomatis di tautan.
        'cs_number' => env('WHATSAPP_CS_NUMBER'),
        'cs_message' => env('WHATSAPP_CS_MESSAGE', 'Halo EduMindAI, saya ingin bertanya mengenai layanan EduMindAI.'),

        'max_text_length' => 4096,
        'handoff_keywords' => [
            'admin', 'manusia', 'operator', 'customer service', 'cs',
            'komplain', 'keluhan', 'refund', 'pengembalian dana', 'batal',
        ],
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
