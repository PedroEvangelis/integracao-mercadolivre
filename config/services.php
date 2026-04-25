<?php

return [
    'mock_server' => [
        'url' => env('MOCK_SERVER_URL', 'http://localhost:8001'),
        'enabled' => env('MOCK_SERVER_ENABLED', false),
    ],
    'mercado_livre' => [
        'client_id' => env('MERCADO_LIVRE_CLIENT_ID'),
        'client_secret' => env('MERCADO_LIVRE_CLIENT_SECRET'),
        'redirect_uri' => env('MERCADO_LIVRE_REDIRECT_URI'),
        'site_id' => env('MERCADO_LIVRE_SITE_ID', 'MLB'),
        'base_url' => env('MERCADO_LIVRE_BASE_URL', 'https://api.mercadolibre.com'),
        'default_category' => env('MERCADO_LIVRE_DEFAULT_CATEGORY', 'MLB1744'),
    ],
    'olx' => [
        'client_id' => env('OLX_CLIENT_ID'),
        'client_secret' => env('OLX_CLIENT_SECRET'),
        'redirect_uri' => env('OLX_REDIRECT_URI'),
        'base_url' => env('OLX_BASE_URL', 'https://apps.olx.com.br/autoupload'),
        'default_category' => env('OLX_DEFAULT_CATEGORY', 'carros'),
    ],
];