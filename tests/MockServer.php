<?php

$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$body = json_decode(file_get_contents('php://input'), true) ?? [];

header('Content-Type: application/json');

$response = match (true) {
    $method === 'POST' && $uri === '/mock/ml/items' => [
        'status' => 201,
        'body' => [
            'id' => 'MLB' . random_int(100000, 999999),
            'title' => $body['title'] ?? 'Mock Vehicle',
            'status' => 'active',
        ],
    ],
    $method === 'PUT' && preg_match('#^/mock/ml/items/([A-Za-z0-9]+)$#', $uri, $matches) => [
        'status' => 200,
        'body' => [
            'id' => $matches[1],
            'title' => $body['title'] ?? 'Mock Vehicle',
            'status' => 'active',
        ],
    ],
    $method === 'PUT' && preg_match('#^/mock/ml/items/([A-Za-z0-9]+)/close$#', $uri, $matches) => [
        'status' => 200,
        'body' => ['id' => $matches[1], 'status' => 'closed'],
    ],
    $method === 'POST' && $uri === '/mock/olx/ads' => [
        'status' => 201,
        'body' => [
            'id' => 'OLX' . random_int(100000, 999999),
            'title' => $body['title'] ?? 'Mock Vehicle',
            'status' => 'active',
        ],
    ],
    $method === 'PUT' && preg_match('#^/mock/olx/ads/([A-Za-z0-9]+)$#', $uri, $matches) => [
        'status' => 200,
        'body' => [
            'id' => $matches[1],
            'title' => $body['title'] ?? 'Mock Vehicle',
            'status' => 'active',
        ],
    ],
    $method === 'DELETE' && preg_match('#^/mock/olx/ads/([A-Za-z0-9]+)$#', $uri, $matches) => [
        'status' => 200,
        'body' => ['id' => $matches[1], 'status' => 'deleted'],
    ],
    default => [
        'status' => 404,
        'body' => ['error' => 'Route not found', 'path' => $uri],
    ],
};

http_response_code($response['status']);
echo json_encode($response['body']);