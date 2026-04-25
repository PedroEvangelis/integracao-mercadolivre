<?php
require __DIR__ . '/vendor/autoload.php';

ob_start();
$status = null;
passthru('php ./vendor/bin/phpunit ' . escapeshellarg($argv[1] ?? '') . ' --testdox', $status);
$output = ob_get_clean();

$fp = fopen('/tmp/test_output.txt', 'w');
fwrite($fp, "STATUS: $status\n");
fwrite($fp, $output);
fclose($fp);

echo "Done. Status: $status\n";