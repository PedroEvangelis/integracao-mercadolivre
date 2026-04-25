<?php

namespace Tests\Traits;

use Illuminate\Support\Facades\Config;

trait WithMockServer
{
    private static ?int $mockServerPort = null;
    private static bool $serverStarted = false;

    protected function startMockServer(): void
    {
        if (self::$serverStarted) {
            return;
        }

        self::$mockServerPort = $this->findAvailablePort(8100, 8200);

        $mockServerPath = __DIR__ . '/../MockServer.php';
        $docRoot = dirname($mockServerPath);

        $command = sprintf(
            'php -S localhost:%d -t %s %s > /dev/null 2>&1 & echo $!',
            self::$mockServerPort,
            escapeshellarg($docRoot),
            escapeshellarg($mockServerPath)
        );

        if (PHP_OS === 'WINNT') {
            $command = sprintf(
                'start /B php -S localhost:%d -t "%s" "%s" > NUL 2>&1',
                self::$mockServerPort,
                $docRoot,
                $mockServerPath
            );
        }

        exec($command);
        usleep(500000);

        $this->configureMockServerUrls();

        self::$serverStarted = true;
    }

    protected function stopMockServer(): void
    {
        if (!self::$serverStarted || self::$mockServerPort === null) {
            return;
        }

        if (PHP_OS === 'WINNT') {
            exec("taskkill /F /IM php.exe /FI \"WINDOWTITLE eq localhost:*\" > NUL 2>&1");
        } else {
            $pid = $this->getServerPid();
            if ($pid) {
                exec("kill $pid 2>/dev/null");
            }
        }

        self::$serverStarted = false;
        self::$mockServerPort = null;
    }

    protected function getMockServerUrl(): string
    {
        return 'http://localhost:' . self::$mockServerPort;
    }

    private function configureMockServerUrls(): void
    {
        $baseUrl = 'http://localhost:' . self::$mockServerPort;

        Config::set('services.mercado_livre.base_url', $baseUrl . '/mock/ml');
        Config::set('services.olx.base_url', $baseUrl . '/mock/olx/ads');
        Config::set('mock_server.url', $baseUrl);
        Config::set('mock_server.enabled', true);
    }

    private function findAvailablePort(int $start = 8100, int $end = 8200): int
    {
        for ($port = $start; $port <= $end; $port++) {
            $connection = @fsockopen('localhost', $port, $errno, $errstr, 1);
            if ($connection === false) {
                return $port;
            }
            fclose($connection);
        }
        return $start;
    }

    private function getServerPid(): ?int
    {
        $output = [];
        exec("lsof -ti:{$this->mockServerPort}", $output);
        return !empty($output[0]) ? (int) $output[0] : null;
    }

    public static function resetMockServer(): void
    {
        self::$serverStarted = false;
        self::$mockServerPort = null;
    }
}