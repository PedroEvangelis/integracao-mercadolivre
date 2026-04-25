<?php

namespace Tests\Unit;

use App\Http\Middleware\SessionOnly;
use Illuminate\Http\Request;
use Tests\TestCase;

class SessionOnlyMiddlewareTest extends TestCase
{
    public function test_session_allowed(): void
    {
        $request = Request::create('/api/test', 'GET');
        $request->attributes->set('auth_type', 'session');

        $middleware = new SessionOnly();
        $response = $middleware->handle($request, fn() => response()->json(['ok' => true]));

        $this->assertEquals(200, $response->getStatusCode());
    }

    public function test_thirdparty_blocked(): void
    {
        $request = Request::create('/api/test', 'GET');
        $request->attributes->set('auth_type', 'thirdParty');

        $middleware = new SessionOnly();
        $response = $middleware->handle($request, fn() => response()->json(['ok' => true]));

        $this->assertEquals(403, $response->getStatusCode());
        $this->assertStringContainsString('session token', $response->getContent());
    }

    public function test_no_auth_type_blocked(): void
    {
        $request = Request::create('/api/test', 'GET');

        $middleware = new SessionOnly();
        $response = $middleware->handle($request, fn() => response()->json(['ok' => true]));

        $this->assertEquals(403, $response->getStatusCode());
    }
}