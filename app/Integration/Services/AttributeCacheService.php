<?php

namespace App\Integration\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AttributeCacheService
{
    private const TTL_NORMAL = 60 * 60 * 24 * 7;
    private const TTL_RETRY = 60 * 60 * 24 * 30;

    private const ML_BASE_URL = 'https://api.mercadolibre.com';
    private const OLX_BASE_URL = 'https://apps.olx.com.br/autoupload';

    public function getMlAttributes(string $categoryId): ?array
    {
        $cacheKey = "ml_category_attributes_{$categoryId}";

        $cached = Cache::get($cacheKey);
        if ($cached !== null) {
            return $cached;
        }

        try {
            $response = Http::timeout(30)->get(self::ML_BASE_URL . "/categories/{$categoryId}/attributes");

            if ($response->successful()) {
                $attributes = $this->normalizeMlAttributes($response->json());
                Cache::put($cacheKey, $attributes, self::TTL_NORMAL);

                Log::info('ML attributes cached', ['category_id' => $categoryId, 'count' => count($attributes)]);

                return $attributes;
            }

            Log::warning('Failed to fetch ML attributes', [
                'category_id' => $categoryId,
                'status' => $response->status(),
            ]);
        } catch (\Exception $e) {
            Log::warning('Exception fetching ML attributes', [
                'category_id' => $categoryId,
                'error' => $e->getMessage(),
            ]);
        }

        Cache::put($cacheKey, ['_error' => 'failed_to_fetch'], self::TTL_RETRY);

        return null;
    }

    public function getMlAttributeValue(string $categoryId, string $attributeKey, string $valueName): ?string
    {
        $attributes = $this->getMlAttributes($categoryId);

        if (!$attributes || !isset($attributes[$attributeKey])) {
            return null;
        }

        $attr = $attributes[$attributeKey];

        if ($attr['value_type'] !== 'list' || empty($attr['values'])) {
            return null;
        }

        foreach ($attr['values'] as $value) {
            if (strtolower($value['name']) === strtolower($valueName)) {
                return $value['id'];
            }
        }

        return null;
    }

    public function getOlxAttributes(string $categoryId): ?array
    {
        $cacheKey = "olx_category_attributes_{$categoryId}";

        $cached = Cache::get($cacheKey);
        if ($cached !== null) {
            return $cached;
        }

        try {
            $response = Http::timeout(30)->get(self::OLX_BASE_URL . "/categories/{$categoryId}/attributes");

            if ($response->successful()) {
                $attributes = $this->normalizeOlxAttributes($response->json());
                Cache::put($cacheKey, $attributes, self::TTL_NORMAL);

                Log::info('OLX attributes cached', ['category_id' => $categoryId, 'count' => count($attributes)]);

                return $attributes;
            }

            Log::warning('Failed to fetch OLX attributes', [
                'category_id' => $categoryId,
                'status' => $response->status(),
            ]);
        } catch (\Exception $e) {
            Log::warning('Exception fetching OLX attributes', [
                'category_id' => $categoryId,
                'error' => $e->getMessage(),
            ]);
        }

        Cache::put($cacheKey, ['_error' => 'failed_to_fetch'], self::TTL_RETRY);

        return null;
    }

    public function refreshMlAttributes(string $categoryId): ?array
    {
        $cacheKey = "ml_category_attributes_{$categoryId}";
        Cache::forget($cacheKey);

        return $this->getMlAttributes($categoryId);
    }

    public function refreshOlxAttributes(string $categoryId): ?array
    {
        $cacheKey = "olx_category_attributes_{$categoryId}";
        Cache::forget($cacheKey);

        return $this->getOlxAttributes($categoryId);
    }

    private function normalizeMlAttributes(array $attributes): array
    {
        $normalized = [];

        foreach ($attributes as $attr) {
            $normalized[$attr['id']] = [
                'id' => $attr['id'],
                'name' => $attr['name'],
                'value_type' => $attr['value_type'] ?? 'string',
                'required' => $attr['tags']['required'] ?? false,
                'values' => array_map(fn($v) => [
                    'id' => $v['id'],
                    'name' => $v['name'],
                ], $attr['values'] ?? []),
            ];
        }

        return $normalized;
    }

    private function normalizeOlxAttributes(array $attributes): array
    {
        $normalized = [];

        foreach ($attributes as $attr) {
            $normalized[$attr['urn']] = [
                'urn' => $attr['urn'],
                'name' => $attr['name'],
                'type' => $attr['type'] ?? 'string',
                'required' => $attr['required'] ?? false,
                'values' => array_map(fn($v) => [
                    'value' => $v['value'],
                    'label' => $v['label'] ?? $v['value'],
                ], $attr['values'] ?? []),
            ];
        }

        return $normalized;
    }

    public function isValidMlValue(string $categoryId, string $attributeKey, string $valueName): bool
    {
        $attributes = $this->getMlAttributes($categoryId);

        if (!$attributes || !isset($attributes[$attributeKey])) {
            return false;
        }

        $attr = $attributes[$attributeKey];

        if ($attr['value_type'] !== 'list' || empty($attr['values'])) {
            return true;
        }

        foreach ($attr['values'] as $value) {
            if (strtolower($value['name']) === strtolower($valueName)) {
                return true;
            }
        }

        return false;
    }

    public function isValidOlxValue(string $categoryId, string $attributeUrn, string $value): bool
    {
        $attributes = $this->getOlxAttributes($categoryId);

        if (!$attributes || !isset($attributes[$attributeUrn])) {
            return false;
        }

        $attr = $attributes[$attributeUrn];

        if (empty($attr['values'])) {
            return true;
        }

        foreach ($attr['values'] as $v) {
            if ($v['value'] === $value) {
                return true;
            }
        }

        return false;
    }

    public function validateMlAttributes(string $categoryId, array $attributes): array
    {
        $mlAttributes = $this->getMlAttributes($categoryId);

        if ($mlAttributes === null) {
            return [
                'valid' => false,
                'error' => 'Unable to validate - could not fetch attributes',
            ];
        }

        $invalid = [];
        $warnings = [];

        foreach ($attributes as $attr) {
            $key = strtoupper($attr['key']);

            if (!isset($mlAttributes[$key])) {
                $warnings[] = "Attribute '{$attr['key']}' is not recognized (will be sent as custom)";
                continue;
            }

            $attrDef = $mlAttributes[$key];

            if ($attrDef['value_type'] === 'list' && !empty($attrDef['values'])) {
                $allowedValues = array_column($attrDef['values'], 'name');
                $validValues = array_map('strtolower', $allowedValues);

                if (!in_array(strtolower($attr['value']), $validValues)) {
                    $invalid[] = [
                        'key' => $attr['key'],
                        'value' => $attr['value'],
                        'allowed' => array_slice($allowedValues, 0, 10),
                    ];
                }
            }
        }

        return [
            'valid' => empty($invalid),
            'invalid' => $invalid,
            'warnings' => $warnings,
        ];
    }
}