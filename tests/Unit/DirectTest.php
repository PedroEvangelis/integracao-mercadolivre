<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class DirectTest extends TestCase
{
    public function test_adds_numbers(): void
    {
        $this->assertEquals(4, 2 + 2);
    }

    public function test_string_contains(): void
    {
        $this->assertStringContainsString('world', 'hello world');
    }
}