<?php

namespace App\Integration\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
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
        $code = $request->get('code');
        $state = $request->get('state');

        if (!$code || !$state) {
            Log::error('OAuth callback missing parameters', [
                'provider' => $provider,
                'has_code' => !empty($code),
                'has_state' => !empty($state),
            ]);
            return response()->json(['message' => 'Missing code or state parameter'], 400);
        }

        $integration = Integration::find($state);

        if (!$integration) {
            Log::error('OAuth callback integration not found', [
                'provider' => $provider,
                'state' => $state,
            ]);
            return response()->json(['message' => 'Integration not found'], 404);
        }

        if ($integration->provider !== $provider) {
            Log::error('OAuth callback provider mismatch', [
                'expected' => $integration->provider,
                'actual' => $provider,
            ]);
            return response()->json(['message' => 'Provider mismatch'], 400);
        }

        try {
            $this->oauthService->handleCallback($integration, $code, (string) $state);
            Log::info('OAuth callback successful', [
                'integration_id' => $integration->id,
                'provider' => $provider,
            ]);
        } catch (\Exception $e) {
            Log::error('OAuth callback failed', [
                'integration_id' => $integration->id,
                'provider' => $provider,
                'error' => $e->getMessage(),
            ]);
            return response()->json(['message' => 'Failed to process OAuth callback: ' . $e->getMessage()], 500);
        }

        return redirect(config('app.frontend_url', '/') . '/integrations?success=1');
    }
}