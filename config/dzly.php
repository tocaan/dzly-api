<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Dzly API Base URL
    |--------------------------------------------------------------------------
    |
    | The base URL for the Dzly API. This should be the root URL without
    | a trailing slash.
    |
    */
    'base_url' => env('DZLY_BASE_URL', 'https://api.dzly.com'),

    /*
    |--------------------------------------------------------------------------
    | Dzly API Token
    |--------------------------------------------------------------------------
    |
    | Your Bearer token for authenticating with the Dzly API.
    |
    */
    'token' => env('DZLY_API_TOKEN', ''),

    /*
    |--------------------------------------------------------------------------
    | Request Timeout
    |--------------------------------------------------------------------------
    |
    | The timeout in seconds for API requests.
    |
    */
    'timeout' => env('DZLY_TIMEOUT', 30),
];

