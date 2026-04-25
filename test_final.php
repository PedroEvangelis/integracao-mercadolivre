<?php

require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

// Criar usuario
$company = App\Company\Models\Company::firstOrCreate(
    ['email' => 'user@mlintegration.local'],
    ['name' => 'User Company', 'password' => 'user123', 'is_active' => true, 'is_admin' => false]
);
$company->save();
$normalId = $company->id;
echo "Normal ID: " . $normalId . "\n\n";

// Login com content-type correto
$req = Illuminate\Http\Request::create('/api/auth/login', 'POST', 
    ['email' => 'user@mlintegration.local', 'password' => 'user123', 'device_name' => 'test']);
$req->headers->set('Content-Type', 'application/json');
$resp = $kernel->handle($req);
$normalToken = json_decode($resp->getContent(), true)['token'] ?? null;
echo "Login normal: " . ($normalToken ? 'OK' : 'FAIL') . "\n";
if (!$normalToken) { echo $resp->getContent() . "\n"; exit(1); }

// Criar veiculo
$req = Illuminate\Http\Request::create('/api/vehicles', 'POST',
    ['title' => 'Gol 1.6', 'price' => 35000, 'currency' => 'BRL', 'zipcode' => '01001000', 'phone' => '11999999999'],
    [], [], ['HTTP_AUTHORIZATION' => 'Bearer ' . $normalToken]);
$resp = $kernel->handle($req);
echo "\nCriar veiculo (normal): " . $resp->getStatusCode() . " | " . ($resp->getStatusCode()===201?'OK':'ERRO') . "\n";
$data = json_decode($resp->getContent(), true);
$vehicleId = $data['data']['id'] ?? null;
if ($vehicleId) echo "Vehicle ID: " . $vehicleId . "\n";

// Criar veiculo ADMIN
$req = Illuminate\Http\Request::create('/api/auth/login', 'POST', 
    ['email' => 'demo@mlintegration.local', 'password' => 'demo123', 'device_name' => 'test']);
$resp = $kernel->handle($req);
$adminToken = json_decode($resp->getContent(), true)['token'] ?? null;

$req = Illuminate\Http\Request::create('/api/vehicles', 'POST',
    ['title' => 'Civic', 'price' => 45000, 'currency' => 'BRL', 'zipcode' => '01001000', 'phone' => '11999999999'],
    [], [], ['HTTP_AUTHORIZATION' => 'Bearer ' . $adminToken]);
$resp = $kernel->handle($req);
echo "Criar veiculo (admin): " . $resp->getStatusCode() . " | " . ($resp->getStatusCode()===201?'OK':'ERRO') . "\n";
$adminVehicleId = json_decode($resp->getContent(), true)['data']['id'] ?? null;
if ($adminVehicleId) echo "Admin Vehicle ID: " . $adminVehicleId . "\n\n";

// Ownership: Normal tenta acessar veiculo do admin
$req = Illuminate\Http\Request::create('/api/vehicles/'.$adminVehicleId, 'GET',
    [], [], ['HTTP_AUTHORIZATION' => 'Bearer ' . $normalToken]);
$resp = $kernel->handle($req);
echo "Ownership - Normal acede veiculo admin: " . $resp->getStatusCode() . " | " . ($resp->getStatusCode()===403?'OK (403)':$resp->getStatusCode()) . "\n";

// Ownership: Normal tenta acessar publicacoes do admin
$req = Illuminate\Http\Request::create('/api/companies/1/publications', 'GET',
    [], [], ['HTTP_AUTHORIZATION' => 'Bearer ' . $normalToken]);
$resp = $kernel->handle($req);
echo "Ownership - Normal acede publicacoes admin: " . $resp->getStatusCode() . " | " . ($resp->getStatusCode()===403?'OK (403)':$resp->getStatusCode()) . "\n\n";

// thirdParty token
$normalCompany = App\Company\Models\Company::find($normalId);
if (!$normalCompany->third_party_token) {
    $normalCompany->third_party_token = bin2hex(random_bytes(32));
    $normalCompany->save();
}
$req = Illuminate\Http\Request::create('/api/vehicles', 'POST',
    ['title' => 'Palio', 'price' => 28000, 'currency' => 'BRL', 'zipcode' => '01001000', 'phone' => '11999999999'],
    [], [], ['HTTP_AUTHORIZATION' => 'Bearer ' . $normalCompany->third_party_token]);
$resp = $kernel->handle($req);
echo "thirdParty - criar veiculo: " . $resp->getStatusCode() . " | " . ($resp->getStatusCode()===201?'OK':'ERRO') . "\n";

// Integracao OAuth
$req = Illuminate\Http\Request::create('/api/integrations/auth-url', 'POST',
    ['provider' => 'ml'], [], [], ['HTTP_AUTHORIZATION' => 'Bearer ' . $normalToken]);
$resp = $kernel->handle($req);
echo "OAuth - auth-url: " . $resp->getStatusCode() . " | " . ($resp->getStatusCode()===200?'OK':'ERRO') . "\n";
$data = json_decode($resp->getContent(), true);
echo "Integration ID: " . ($data['integration_id'] ?? 'N/A') . "\n\n";

echo "=== FIM DOS TESTES ===\n";