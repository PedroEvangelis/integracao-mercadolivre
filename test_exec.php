<?php
$output = [];
$returnCode = 0;
$startTime = microtime(true);

exec('php ./vendor/bin/phpunit tests/Unit/DirectTest.php --testdox 2>&1', $output, $returnCode);

$log = fopen('/tmp/test_exec.log', 'w');
fwrite($log, "Return code: $returnCode\n");
fwrite($log, "Duration: " . (microtime(true) - $startTime) . "s\n");
fwrite($log, "Output:\n" . implode("\n", $output) . "\n");
fclose($log);