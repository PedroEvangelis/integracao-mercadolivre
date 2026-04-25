<?php

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

// Login user
$request = Illuminate\Http\Request::create(
    '/api/auth/login',
    'POST',
    ['email' => 'user@test.com', 'password' => 'test123', 'device_name' => 'test']
);
$response = $kernel->handle($request);
$data = json_decode($response->getContent(), true);
$token = $data['token'] ?? null;

echo "Token raw: " . $token . "\n";
echo "Token hash (sha256): " . hash('sha256', $token) . "\n\n";

// Check tokens no banco
$tokens = \Laravel\Sanctum\PersonalAccessToken::all();
echo "Tokens no banco: " . count($tokens) . "\n";
foreach ($tokens as $t) {
    echo "  - ID: " . $t->id . ", tokenable_type: " . $t->tokenable_type . ", tokenable_id: " . $t->tokenable_id . "\n";
    echo "    name: " . $t->name . ", token: " . $t->token . "\n";
    echo "    hash: " . hash('sha256', $t->token) . "\n";
    if ($t->token === $token) {
        echo "    *** MATCH (raw) ***\n";
    }
    if (hash('sha256', $token) === $t->token) {
        echo "    *** MATCH (hash) ***\n";
    }
}
echo "\n";

// Tentar buscar
$hashed = hash('sha256', $token);
$found = \Laravel\Sanctum\PersonalAccessToken::where('token', $hashed)->first();
echo "Busca por hash: " . ($found ? 'ENCONTRADO' : 'NAO ENCONTRADO') . "\n";