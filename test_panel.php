<?php

require __DIR__.'/vendor/autoload.php';

$app = require __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$request = Illuminate\Http\Request::create('/panel/login', 'GET');
$response = $kernel->handle($request);

$content = $response->getContent();

// Save content to file
file_put_contents(__DIR__.'/test_output.html', $content);

echo "Content saved to test_output.html\n";
echo "Status: " . $response->getStatusCode() . "\n";
echo "Content length: " . strlen($content) . "\n";

// Check for scripts
if (strpos($content, '<script') !== false) {
    echo "Found <script> tags\n";
} else {
    echo "No <script> tags found\n";
}

// Check for build path
if (strpos($content, '/build/') !== false) {
    echo "Found /build/ path\n";
}

// Print first 500 chars
echo "\nFirst 500 chars:\n" . substr($content, 0, 500) . "\n";