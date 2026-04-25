<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VehicleUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'external_id' => 'sometimes|nullable|string|max:255',
            'title' => 'sometimes|string|min:2|max:90',
            'description' => 'sometimes|nullable|string|max:6000',
            'price' => 'sometimes|integer|min:0',
            'currency' => 'sometimes|string|size:3',
            'type' => 'sometimes|in:s,u',
            'zipcode' => 'sometimes|string|size:8',
            'phone' => 'sometimes|string|digits:10',
            'phone_hidden' => 'sometimes|boolean',
            'images' => 'sometimes|nullable|array|min:1',
            'images.*' => ['url'],
            'video_url' => 'sometimes|nullable|url',
            'attributes' => 'sometimes|nullable|array',
            'attributes.*.key' => ['required_with:attributes', 'string'],
            'attributes.*.value' => ['required_with:attributes', 'string'],
            'brand' => 'sometimes|nullable|string|max:255',
            'model' => 'sometimes|nullable|string|max:255',
            'year' => 'sometimes|nullable|integer|min:1900|max:'.(date('Y') + 1),
            'color' => 'sometimes|nullable|string|max:100',
            'fuel_type' => 'sometimes|nullable|string|max:100',
            'transmission' => 'sometimes|nullable|string|in:manual,automatic',
            'mileage' => 'sometimes|nullable|integer|min:0',
            'doors' => 'sometimes|nullable|integer|in:2,3,4,5',
        ];
    }

    public function bodyParameters(): array
    {
        return [
            'title' => [
                'description' => 'Vehicle title',
                'example' => 'Honda Civic 2020',
            ],
            'description' => [
                'description' => 'Vehicle description',
            ],
            'price' => [
                'description' => 'Price in cents',
                'example' => 5000000,
            ],
            'images' => [
                'description' => 'Array of image URLs',
            ],
            'attributes' => [
                'description' => 'Vehicle specifications',
            ],
        ];
    }
}