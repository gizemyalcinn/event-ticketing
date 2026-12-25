<?php

/*
| Which other websites' JavaScript may read the API from a browser. None by default: the site
| and its API docs share one address, and server or mobile clients are not subject to CORS.
| To allow a separate frontend: CORS_ALLOWED_ORIGINS=https://app.example.com (comma separated).
*/

return [

    'paths' => ['api/*'],

    'allowed_methods' => ['GET', 'POST', 'DELETE'],

    'allowed_origins' => array_values(array_filter(array_map('trim', explode(',', (string) env('CORS_ALLOWED_ORIGINS', ''))))),

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['Accept', 'Authorization', 'Content-Type'],

    'exposed_headers' => [],

    'max_age' => 0,

    // The API uses Bearer tokens, never cookies.
    'supports_credentials' => false,

];
