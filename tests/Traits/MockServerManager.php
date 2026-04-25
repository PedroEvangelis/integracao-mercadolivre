<?php

namespace Tests\Traits;

use Illuminate\Support\Facades\Config;

trait MockServerManager
{
    private static ?int $mockServerPort = null;
    private static ?int $mockServerPid = null;

    public static function startMockServer(): void
    {
        if (self::$mockServerPid !== null) {
            return;
        }

        self::$mockServerPort = self::findAvailablePort();

        Config::set('services.mock_server.url', 'http://localhost:' . self::$mockServerPort);
        Config::set('services.mock_server.enabled', true);
        Config::set('services.mercado_livre.base_url', 'http://localhost:' . self::$mockServerPort . '/mock/ml');
        Config::set('services.olx.base_url', 'http://localhost:' . self::$mockServerPort . '/mock/olx/ads');

        $serverPath = __DIR__ . '/../mock_server.php';
        $command = sprintf(
            'php -S localhost:%d "%s" > /dev/null 2>&1 & echo $!',
            self::$mockServerPort,
            escapeshellarg(dirname($serverPath))
        );

        if (PHP_OS === 'WINNT') {
            $command = sprintf(
                'start /B php -S localhost:%d -t "%s" > NUL 2>&1',
                self::$mockServerPort,
                escapeshellarg(dirname($serverPath))
            );
        }

        exec($command);
        usleep(500000);

        self::$mockServerPid = self::$mockServerPort;
    }

    public static function stopMockServer(): void
    {
        if (self::$mockServerPid === null) {
            return;
        }

        if (PHP_OS === 'WINNT') {
            exec("taskkill /F /IM php.exe /FI \"WINDOWTITLE eq localhost:*\" > NUL 2>&1");
        } else {
            exec("kill $(lsof -ti:{$self::$mockServerPort}) 2>/dev/null");
        }

        self::$mockServerPid = null;
        self::$mockServerPort = null;
    }

    private static function findAvailablePort(int $start = 8100, int $end = 8200): int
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

    public static function getMockServerUrl(): string
    {
        return 'http://localhost:' . self::$mockServerPort;
    }
}