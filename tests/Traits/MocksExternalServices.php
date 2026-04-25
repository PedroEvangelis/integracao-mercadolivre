<?php

namespace Tests\Traits;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Mockery;

trait MocksExternalServices
{
    protected function mockHttp(string $response = null, int $status = 200): void
    {
        Http::fake([
            '*' => Http::response($response ?? [], $status),
        ]);
    }

    protected function mockHttpJson(array $data, int $status = 200): void
    {
        Http::fake([
            '*' => Http::response($data, $status),
        ]);
    }

    protected function mockQueue(): void
    {
        Queue::fake();
    }

    protected function assertQueuePushed(string $job, $callback = null): void
    {
        Queue::assertPushed($job, $callback);
    }

    protected function assertQueueNotPushed(string $job): void
    {
        Queue::assertNotPushed($job);
    }
}