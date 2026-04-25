<?php

require __DIR__ . '/vendor/autoload.php';

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$request = Request::capture();
$response = $kernel->handle($request);

$mlRoutes = [
    '/items' => 'create',
    '/items/{id}' => 'update',
    '/items/{id}/delete' => 'delete',
];

$olxRoutes = [
    '/ads' => 'create',
    '/ads/{id}' => 'update',
    '/ads/{id}' => 'delete',
];

header('Content-Type: application/json');

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

if (strpos($uri, '/mock/ml') === 0) {
    $path = str_replace('/mock/ml', '', $uri);
    echo json_encode(generateMockResponse('ml', $path, $method));
    exit;
}

if (strpos($uri, '/mock/olx') === 0) {
    $path = str_replace('/mock/olx', '', $uri);
    echo json_encode(generateMockResponse('olx', $path, $method));
    exit;
}

http_response_code(404);
echo json_encode(['error' => 'Not found', 'path' => $uri]);
exit;

function generateMockResponse(string $provider, string $path, string $method): array
{
    $id = strtoupper(substr($provider, 0, 2)) . random_int(100000, 999999);

    if ($provider === 'ml') {
        return match ($path) {
            '/items' => [
                'id' => $id,
                'title' => 'Mock Vehicle',
                'status' => 'active',
            ],
            '/items/' . basename($path) => [
                'id' => basename($path),
                'status' => 'active',
            ],
            default => ['id' => $id, 'status' => 'active'],
        };
    }

    if ($provider === 'olx') {
        return match ($path) {
            '/ads' => [
                'id' => $id,
                'title' => 'Mock Vehicle',
                'status' => 'active',
            ],
            '/ads/' . basename($path) => [
                'id' => basename($path),
                'status' => 'active',
            ],
            default => ['id' => $id, 'status' => 'active'],
        };
    }

    return ['id' => $id, 'status' => 'active'];
}