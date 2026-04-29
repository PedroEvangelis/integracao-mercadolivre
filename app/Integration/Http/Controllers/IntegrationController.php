<?php

namespace App\Integration\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Integration\Models\Integration;
use App\Integration\Services\OAuthService;
use App\Integration\Http\Requests\IntegrationAuthUrlRequest;
use App\Integration\Http\Requests\IntegrationUpdateRequest;
use Knuckles\Attributes\Group;
use Knuckles\Attributes\Response;

#[Group('Integrations')]
class IntegrationController extends Controller
{
    public function __construct(
        private OAuthService $oauthService
    ) {}

    #[Response(['application/json'], 200, '{"data": [...], "current_page": 1, "per_page": 20, "total": 100}')]
    public function index(Request $request)
    {
        $integrations = $request->user()->integrations()->paginate(20);

        return response()->json($integrations);
    }

    #[Response(['application/json'], 200, '{"url": "https://auth.mercadolibre.com/...", "integration_id": 1}')]
    public function authUrl(IntegrationAuthUrlRequest $request)
    {
        $integration = Integration::firstOrCreate(
            [
                'company_id' => $request->user()->id,
                'provider' => $request->provider,
            ],
            ['is_active' => false]
        );

        $url = $this->oauthService->getAuthorizationUrl($integration);

        return response()->json(['url' => $url, 'integration_id' => $integration->id]);
    }

    public function update(IntegrationUpdateRequest $request, Integration $integration)
    {
        if ($integration->company_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($request->has('is_active')) {
            $integration->update([
                'is_active' => filter_var($request->is_active, FILTER_VALIDATE_BOOLEAN),
            ]);
        }

        return response()->json([
            'data' => $integration->fresh(),
            'message' => 'Integration updated successfully',
        ]);
    }

    public function destroy(Request $request, Integration $integration)
    {
        if ($integration->company_id !== $request->user()->id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $integration->delete();

        return response()->json(null, 204);
    }

    public function callback(Request $request, string $provider)
    {
        $companyId = $request->get('company_id') ?? $request->session()->get('company_id');
        $code = $request->get('code');
        $state = $request->get('state');

        if (!$companyId) {
            return response()->json(['message' => 'Company not identified'], 400);
        }

        $integration = Integration::firstOrCreate(
            [
                'company_id' => $companyId,
                'provider' => $provider,
            ],
            ['is_active' => false]
        );

        $this->oauthService->handleCallback($integration, $code, $state);

        return redirect(config('app.frontend_url', '/') . '/integrations?success=1');
    }
}