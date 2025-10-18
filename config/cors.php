<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your settings for cross-origin resource sharing
    | or "CORS". This determines what cross-origin operations may execute
    | in web browsers.
    |
    */

    'paths' => ['api/*'],

    'allowed_methods' => ['*'],

    // Allow your React dev server
    'allowed_origins' => ['http://localhost:3000'],

    // Optional: allow all localhost ports (useful in development)
    'allowed_origins_patterns' => ['/localhost:\d+/'],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    // Set to true only if you need cookies/auth (otherwise false)
    'supports_credentials' => false,

];
