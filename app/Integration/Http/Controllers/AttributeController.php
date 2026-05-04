<?php

namespace App\Integration\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use App\Integration\Services\AttributeCacheService;
use Knuckles\Scribe\Attributes\Group;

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

        $result = $this->attributeService->validateMlAttributes($categoryId, $validated['attributes']);

        if (isset($result['error'])) {
            return response()->json([
                'error' => $result['error'],
                'category_id' => $categoryId,
            ], 502);
        }

        return response()->json($result);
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