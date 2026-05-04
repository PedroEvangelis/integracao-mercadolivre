<?php
$host = getenv('DB_HOST') ?: 'mysql';
$user = getenv('DB_USERNAME') ?: 'root';
$pass = getenv('DB_PASSWORD') ?: 'root';
$db = getenv('DB_DATABASE') ?: 'ml_integration';
echo "Trying: $host $user $db\n";
try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    echo "Connected OK!\n";
} catch (PDOException $e) {
    echo "Failed: " . $e->getMessage() . "\n";
}