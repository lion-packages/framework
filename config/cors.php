<?php

/**
 * -----------------------------------------------------------------------------
 * Cross-Origin Resource Sharing (CORS) Configuration.
 * -----------------------------------------------------------------------------
 * Here you can configure your settings for cross-origin resource sharing or
 * "CORS". This determines which cross-origin operations can be executed in web
 * browsers.
 * -----------------------------------------------------------------------------
 */

/** @var string $serverUrlAud */
$serverUrlAud = env('SERVER_URL_AUD', 'http://localhost:5173');

return [
    'headers' => [
        'Access-Control-Allow-Origin' => $serverUrlAud,
        'Access-Control-Allow-Methods' => 'GET, POST, PUT, DELETE, PATCH, OPTIONS',
        'Access-Control-Allow-Headers' => 'Origin, X-Requested-With, Content-Type, Accept, Authorization',
        'Access-Control-Max-Age' => '3600',
        'Content-Type' => 'application/json; charset=UTF-8',
    ],
    'ini' => [
        'expose_php' => 'off',
    ],
    'remove_headers' => [
        'X-Powered-By',
    ],
];
