<?php

namespace App\Integration\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Integration\Services\AttributeCacheService;
use Knuckles\Attributes\Group;

#[Group('Integrations')]
class AttributeController extends Controller
{
    public function __construct(
        private AttributeCacheService $attributeService
    ) {}

    public function ml(string $categoryId)
    {
        $attributes = $this->attributeService->getMlAttributes($categoryId);

        if ($attributes === null) {
            return response()->json([
                'error' => 'Failed to fetch attributes',
                'category_id' => $categoryId,
            ], 502);
        }

        return response()->json([
            'category_id' => $categoryId,
            'attributes' => $attributes,
        ]);
    }

    public function olx(string $categoryId)
    {
        $attributes = $this->attributeService->getOlxAttributes($categoryId);

        if ($attributes === null) {
            return response()->json([
                'error' => 'Failed to fetch attributes',
                'category_id' => $categoryId,
            ], 502);
        }

        return response()->json([
            'category_id' => $categoryId,
            'attributes' => $attributes,
        ]);
    }

    public function validateMl(Request $request, string $categoryId)
    {
        $validated = $request->validate([
            'attributes' => 'required|array',
            'attributes.*.key' => 'required|string',
            'attributes.*.value' => 'required|string',
        ]);

        $attributes = $this->attributeService->getMlAttributes($categoryId);

        if ($attributes === null) {
            return response()->json([
                'error' => 'Unable to validate - could not fetch attributes',
                'category_id' => $categoryId,
            ], 502);
        }

        $invalid = [];
        $warnings = [];

        foreach ($validated['attributes'] as $attr) {
            $key = strtoupper($attr['key']);

            if (!isset($attributes[$key])) {
                $warnings[] = "Attribute '{$attr['key']}' is not recognized (will be sent as custom)";
                continue;
            }

            $attrDef = $attributes[$key];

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

        return response()->json([
            'valid' => empty($invalid),
            'invalid' => $invalid,
            'warnings' => $warnings,
        ]);
    }

    public function refreshMl(string $categoryId)
    {
        $attributes = $this->attributeService->refreshMlAttributes($categoryId);

        if ($attributes === null) {
            return response()->json([
                'error' => 'Failed to refresh attributes',
                'category_id' => $categoryId,
            ], 502);
        }

        return response()->json([
            'message' => 'Attributes refreshed',
            'category_id' => $categoryId,
            'attributes' => $attributes,
        ]);
    }

    public function refreshOlx(string $categoryId)
    {
        $attributes = $this->attributeService->refreshOlxAttributes($categoryId);

        if ($attributes === null) {
            return response()->json([
                'error' => 'Failed to refresh attributes',
                'category_id' => $categoryId,
            ], 502);
        }

        return response()->json([
            'message' => 'Attributes refreshed',
            'category_id' => $categoryId,
            'attributes' => $attributes,
        ]);
    }
}