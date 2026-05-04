<?php

namespace App\Integration\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Log;
use App\Integration\Models\Integration;
use App\Integration\Services\IntegrationService;
use App\Integration\Http\Requests\IntegrationAuthUrlRequest;
use App\Integration\Http\Requests\IntegrationUpdateRequest;
use Knuckles\Attributes\Group;
use Knuckles\Attributes\Response;

#[Group('Integrations')]
class IntegrationController extends Controller
{
    public function __construct(
        private IntegrationService $integrationService
    ) {}

    #[Response(['application/json'], 200, '{"data": [...], "current_page": 1, "per_page": 20, "total": 100}')]
    public function index(Request $request)
    {
        $integrations = $this->integrationService->getIntegrations($request->user());

        return response()->json($integrations);
    }

    #[Response(['application/json'], 200, '{"url": "https://auth.mercadolibre.com/...", "integration_id": 1}')]
    public function authUrl(IntegrationAuthUrlRequest $request)
    {
        $result = $this->integrationService->getAuthUrl(
            $request->user(),
            $request->provider
        );

        return response()->json([
            'url' => $result['url'],
            'integration_id' => $result['integration']->id
        ]);
    }

    public function update(IntegrationUpdateRequest $request, Integration $integration)
    {
        try {
            $updated = $this->integrationService->update(
                $integration,
                $request->only(['is_active']),
                $request->user()
            );

            return response()->json([
                'data' => $updated,
                'message' => 'Integration updated successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], $e->getCode());
        }
    }

    public function destroy(Request $request, Integration $integration)
    {
        try {
            $this->integrationService->delete($integration, $request->user());

            return response()->json(null, 204);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], $e->getCode());
        }
    }

    public function callback(Request $request, string $provider)
    {
        $code = $request->get('code');
        $state = $request->get('state');

        if (!$code || !$state) {
            Log::channel('daily')->error('OAuth callback missing parameters', [
                'provider' => $provider,
                'has_code' => !empty($code),
                'has_state' => !empty($state),
            ]);
            return response()->json(['message' => 'Missing code or state parameter'], 400);
        }

        $integration = Integration::find($state);

        if (!$integration) {
            Log::channel('daily')->error('OAuth callback integration not found', [
                'provider' => $provider,
                'state' => $state,
            ]);
            return response()->json(['message' => 'Integration not found'], 404);
        }

        if ($integration->provider !== $provider) {
            Log::channel('daily')->error('OAuth callback provider mismatch', [
                'expected' => $integration->provider,
                'actual' => $provider,
            ]);
            return response()->json(['message' => 'Provider mismatch'], 400);
        }

        try {
            $this->integrationService->handleCallback($integration, $code, (string) $state);
            Log::channel('daily')->info('OAuth callback successful', [
                'integration_id' => $integration->id,
                'provider' => $provider,
            ]);
        } catch (\Exception $e) {
            Log::channel('daily')->error('OAuth callback failed', [
                'integration_id' => $integration->id,
                'provider' => $provider,
                'error' => $e->getMessage(),
            ]);
            return response()->json(['message' => 'Failed to process OAuth callback: ' . $e->getMessage()], 500);
        }

        return redirect(config('app.frontend_url', '/') . '/integrations?success=1');
    }
}