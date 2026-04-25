<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class MockServerTest extends TestCase
{
    private string $mockServerPath;
    private string $docRoot;

    protected function setUp(): void
    {
        parent::setUp();
        $this->mockServerPath = __DIR__ . '/../MockServer.php';
        $this->docRoot = dirname($this->mockServerPath);
    }

    public function test_mock_server_file_exists(): void
    {
        $this->assertFileExists($this->mockServerPath);
    }

    public function test_mock_server_content_is_valid_php(): void
    {
        $content = file_get_contents($this->mockServerPath);

        $hasOpeningTag = strpos($content, '<?php') !== false;
        $hasClosingTag = strpos($content, '?>') !== false || strpos($content, '<?php') !== false;

        $this->assertNotFalse($hasOpeningTag, 'File should start with <?php');
    }

    public function test_mock_server_has_ml_routes(): void
    {
        $content = file_get_contents($this->mockServerPath);

        $this->assertStringContainsString('/mock/ml/items', $content);
        $this->assertStringContainsString("'POST'", $content);
        $this->assertStringContainsString("'PUT'", $content);
    }

    public function test_mock_server_has_olx_routes(): void
    {
        $content = file_get_contents($this->mockServerPath);

        $this->assertStringContainsString('/mock/olx/ads', $content);
        $this->assertStringContainsString("'DELETE'", $content);
    }

    public function test_mock_server_returns_json(): void
    {
        $content = file_get_contents($this->mockServerPath);

        $this->assertStringContainsString("header('Content-Type: application/json')", $content);
        $this->assertStringContainsString('json_encode', $content);
    }

    public function test_mock_server_generates_mlb_id(): void
    {
        $content = file_get_contents($this->mockServerPath);

        $this->assertStringContainsString("'MLB'", $content);
    }

    public function test_mock_server_generates_olx_id(): void
    {
        $content = file_get_contents($this->mockServerPath);

        $this->assertStringContainsString("'OLX'", $content);
    }
}