<?php

namespace Tests\Unit;

use App\Http\Middleware\ThirdPartyOrSession;
use Illuminate\Http\Request;
use Tests\TestCase;

class ThirdPartyOrSessionMiddlewareTest extends TestCase
{
    public function test_thirdparty_auth_type_allowed(): void
    {
        $request = Request::create('/api/test', 'GET');
        $request->attributes->set('auth_type', 'thirdParty');

        $middleware = new ThirdPartyOrSession();
        $response = $middleware->handle($request, fn() => response()->json(['ok' => true]));

        $this->assertEquals(200, $response->getStatusCode());
    }

    public function test_session_auth_type_allowed(): void
    {
        $request = Request::create('/api/test', 'GET');
        $request->attributes->set('auth_type', 'session');

        $middleware = new ThirdPartyOrSession();
        $response = $middleware->handle($request, fn() => response()->json(['ok' => true]));

        $this->assertEquals(200, $response->getStatusCode());
    }

    public function test_no_auth_type_returns_401(): void
    {
        $request = Request::create('/api/test', 'GET');

        $middleware = new ThirdPartyOrSession();
        $response = $middleware->handle($request, fn() => response()->json(['ok' => true]));

        $this->assertEquals(401, $response->getStatusCode());
        $this->assertStringContainsString('Token required', $response->getContent());
    }

    public function test_invalid_auth_type_returns_401(): void
    {
        $request = Request::create('/api/test', 'GET');
        $request->attributes->set('auth_type', 'invalid');

        $middleware = new ThirdPartyOrSession();
        $response = $middleware->handle($request, fn() => response()->json(['ok' => true]));

        $this->assertEquals(401, $response->getStatusCode());
    }
}