<?php

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$body = json_decode(file_get_contents('php://input'), true) ?? [];

if ($method === 'POST' && $uri === '/mock/ml/items') {
    http_response_code(201);
    echo json_encode([
        'id' => 'MLB' . random_int(100000, 999999),
        'title' => $body['title'] ?? 'Mock Vehicle',
        'status' => 'active',
    ]);
    exit;
}

if ($method === 'PUT' && preg_match('#^/mock/ml/items/([A-Za-z0-9]+)$#', $uri, $matches)) {
    http_response_code(200);
    echo json_encode([
        'id' => $matches[1],
        'title' => $body['title'] ?? 'Mock Vehicle',
        'status' => 'active',
    ]);
    exit;
}

if ($method === 'PUT' && preg_match('#^/mock/ml/items/([A-Za-z0-9]+)/close$#', $uri, $matches)) {
    http_response_code(200);
    echo json_encode(['id' => $matches[1], 'status' => 'closed']);
    exit;
}

if ($method === 'POST' && $uri === '/mock/olx/ads') {
    http_response_code(201);
    echo json_encode([
        'id' => 'OLX' . random_int(100000, 999999),
        'title' => $body['title'] ?? 'Mock Vehicle',
        'status' => 'active',
    ]);
    exit;
}

if ($method === 'PUT' && preg_match('#^/mock/olx/ads/([A-Za-z0-9]+)$#', $uri, $matches)) {
    http_response_code(200);
    echo json_encode([
        'id' => $matches[1],
        'title' => $body['title'] ?? 'Mock Vehicle',
        'status' => 'active',
    ]);
    exit;
}

if ($method === 'DELETE' && preg_match('#^/mock/olx/ads/([A-Za-z0-9]+)$#', $uri, $matches)) {
    http_response_code(200);
    echo json_encode(['id' => $matches[1], 'status' => 'deleted']);
    exit;
}

http_response_code(404);
echo json_encode(['error' => 'Route not found', 'path' => $uri]);