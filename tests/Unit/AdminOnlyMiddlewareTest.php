<?php

namespace Tests\Unit;

use App\Http\Middleware\AdminOnly;
use App\Company\Models\Company;
use Illuminate\Http\Request;
use Tests\TestCase;
use Mockery;

class AdminOnlyMiddlewareTest extends TestCase
{
    public function test_admin_passes_through(): void
    {
        $company = Company::make([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'is_admin' => true,
            'is_active' => true,
        ]);

        $request = Request::create('/api/admin/companies', 'GET');
        $request->setUserResolver(fn() => $company);

        $middleware = new AdminOnly();

        $response = $middleware->handle($request, fn() => response()->json(['ok' => true]));

        $this->assertEquals(200, $response->getStatusCode());
    }

    public function test_non_admin_blocked(): void
    {
        $company = Company::make([
            'name' => 'Client',
            'email' => 'client@example.com',
            'is_admin' => false,
            'is_active' => true,
        ]);

        $request = Request::create('/api/admin/companies', 'GET');
        $request->setUserResolver(fn() => $company);

        $middleware = new AdminOnly();

        $response = $middleware->handle($request, fn() => response()->json(['ok' => true]));

        $this->assertEquals(403, $response->getStatusCode());
    }

    public function test_unauthenticated_blocked(): void
    {
        $request = Request::create('/api/admin/companies', 'GET');
        $request->setUserResolver(fn() => null);

        $middleware = new AdminOnly();

        $response = $middleware->handle($request, fn() => response()->json(['ok' => true]));

        $this->assertEquals(403, $response->getStatusCode());
    }

    public function test_inactive_admin_blocked(): void
    {
        $company = Company::make([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'is_admin' => true,
            'is_active' => false,
        ]);

        $request = Request::create('/api/admin/companies', 'GET');
        $request->setUserResolver(fn() => $company);

        $middleware = new AdminOnly();

        $response = $middleware->handle($request, fn() => response()->json(['ok' => true]));

        $this->assertEquals(403, $response->getStatusCode());
    }
}