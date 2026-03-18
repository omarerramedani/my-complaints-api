<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your settings for cross-origin resource sharing
    | or "CORS". This determines what cross-origin operations may execute
    | in web browsers. You are free to adjust these settings as needed.
    |
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    // نستخدم المتغيرات التي وضعتها في الـ .env ليكون الكود مرناً
    'allowed_origins' => [
        env('FRONTEND_URL', 'http://localhost:3001'),
        'http://127.0.0.1:3001',
    ],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    // اجعلها true لتتمكن من إرسال الـ Cookies أو الـ Auth Headers مستقبلاً
    'supports_credentials' => true,

];