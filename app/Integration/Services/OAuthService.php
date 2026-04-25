<?php

namespace App\Integration\Services;

use App\Integration\Models\Integration;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OAuthService
{
    public function getAuthorizationUrl(Integration $integration): string
    {
        $config = $this->getProviderConfig($integration->provider);

        $params = [
            'client_id' => $config['client_id'],
            'redirect_uri' => $config['redirect_uri'],
            'response_type' => 'code',
            'scope' => $config['scope'] ?? '',
            'state' => $integration->id,
        ];

        return $config['auth_url'] . '?' . http_build_query($params);
    }

    public function handleCallback(Integration $integration, string $code, string $state): void
    {
        if ($state != $integration->id) {
            throw new \InvalidArgumentException('Invalid state parameter');
        }

        $config = $this->getProviderConfig($integration->provider);

        $response = Http::post($config['token_url'], [
            'grant_type' => 'authorization_code',
            'client_id' => $config['client_id'],
            'client_secret' => $config['client_secret'],
            'code' => $code,
            'redirect_uri' => $config['redirect_uri'],
        ]);

        if ($response->failed()) {
            Log::error('OAuth callback failed', ['provider' => $integration->provider, 'response' => $response->body()]);
            throw new \RuntimeException('Failed to exchange authorization code');
        }

        $data = $response->json();

        $updateData = [
            'access_token' => $data['access_token'],
            'refresh_token' => $data['refresh_token'] ?? null,
            'expires_at' => now()->addSeconds($data['expires_in']),
            'is_active' => true,
        ];

        if (isset($data['user_id'])) {
            $updateData['external_user_id'] = (string) $data['user_id'];
        }

        $integration->update($updateData);

        Log::info('OAuth integration connected', ['integration_id' => $integration->id, 'provider' => $integration->provider]);
    }

    public function refreshToken(Integration $integration): bool
    {
        if (!$integration->refresh_token) {
            return false;
        }

        $config = $this->getProviderConfig($integration->provider);

        $response = Http::post($config['token_url'], [
            'grant_type' => 'refresh_token',
            'client_id' => $config['client_id'],
            'client_secret' => $config['client_secret'],
            'refresh_token' => $integration->refresh_token,
        ]);

        if ($response->failed()) {
            $status = $response->status();

            if ($status >= 500 && $status < 600) {
                Log::warning('OAuth token refresh failed (server error)', [
                    'integration_id' => $integration->id,
                    'provider' => $integration->provider,
                    'status' => $status,
                ]);
                return false;
            }

            if ($status === 429) {
                Log::warning('OAuth token refresh rate limited', [
                    'integration_id' => $integration->id,
                    'provider' => $integration->provider,
                ]);
                return false;
            }

            Log::error('OAuth token refresh failed (client error)', [
                'integration_id' => $integration->id,
                'provider' => $integration->provider,
                'status' => $status,
                'response' => $response->body(),
            ]);

            $integration->update(['is_active' => false]);
            return false;
        }

        $data = $response->json();

        $integration->update([
            'access_token' => $data['access_token'],
            'refresh_token' => $data['refresh_token'] ?? $integration->refresh_token,
            'expires_at' => now()->addSeconds($data['expires_in']),
        ]);

        Log::info('OAuth token refreshed successfully', [
            'integration_id' => $integration->id,
            'provider' => $integration->provider,
        ]);

        return true;
    }

    private function getProviderConfig(string $provider): array
    {
        return match ($provider) {
            'ml' => [
                'client_id' => config('services.mercado_livre.client_id'),
                'client_secret' => config('services.mercado_livre.client_secret'),
                'redirect_uri' => config('services.mercado_livre.redirect_uri'),
                'auth_url' => 'https://auth.mercadolivre.com.br/authorization',
                'token_url' => 'https://api.mercadolibre.com/oauth/token',
                'scope' => 'offline_access',
            ],
            'olx' => [
                'client_id' => config('services.olx.client_id'),
                'client_secret' => config('services.olx.client_secret'),
                'redirect_uri' => config('services.olx.redirect_uri'),
                'auth_url' => 'https://auth.olx.com.br/oauth',
                'token_url' => 'https://auth.olx.com.br/oauth/token',
                'scope' => 'autoupload',
            ],
            default => throw new \InvalidArgumentException("Provider not supported: {$provider}"),
        };
    }
}