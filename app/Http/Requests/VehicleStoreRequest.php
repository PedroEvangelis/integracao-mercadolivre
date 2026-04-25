<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VehicleStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'company_id' => ['nullable', 'exists:companies,id'],
            'external_id' => ['nullable', 'string', 'max:255'],
            'title' => ['required', 'string', 'min:2', 'max:90'],
            'description' => ['nullable', 'string', 'max:6000'],
            'price' => ['required', 'integer', 'min:0'],
            'currency' => ['nullable', 'string', 'size:3'],
            'type' => ['nullable', 'in:s,u'],
            'zipcode' => ['required', 'string', 'size:8'],
            'phone' => ['required', 'string', 'digits:10'],
            'phone_hidden' => ['nullable', 'boolean'],
            'images' => ['nullable', 'array', 'min:1'],
            'images.*' => ['url'],
            'video_url' => ['nullable', 'url'],
            'attributes' => ['nullable', 'array'],
            'attributes.*.key' => ['required_with:attributes', 'string'],
            'attributes.*.value' => ['required_with:attributes', 'string'],
            'brand' => ['nullable', 'string', 'max:255'],
            'model' => ['nullable', 'string', 'max:255'],
            'year' => ['nullable', 'integer', 'min:1900', 'max:'.(date('Y') + 1)],
            'color' => ['nullable', 'string', 'max:100'],
            'fuel_type' => ['nullable', 'string', 'max:100'],
            'transmission' => ['nullable', 'string', 'in:manual,automatic'],
            'mileage' => ['nullable', 'integer', 'min:0'],
            'doors' => ['nullable', 'integer', 'in:2,3,4,5'],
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
                'example' => 'Carro seminovo, único dono',
            ],
            'price' => [
                'description' => 'Price in cents',
                'example' => 5000000,
            ],
            'zipcode' => [
                'description' => 'ZIP code',
                'example' => '01201000',
            ],
            'phone' => [
                'description' => 'Contact phone (digits only)',
                'example' => '1199999999',
            ],
            'images' => [
                'description' => 'Array of image URLs',
                'example' => ['https://example.com/img1.jpg'],
            ],
            'video_url' => [
                'description' => 'YouTube video URL',
                'example' => 'https://youtube.com/watch?v=abc',
            ],
            'attributes' => [
                'description' => 'Vehicle specifications',
                'example' => [
                    ['key' => 'BRAND', 'value' => 'Honda'],
                    ['key' => 'MODEL', 'value' => 'Civic'],
                ],
            ],
            'brand' => [
                'description' => 'Vehicle brand (optional)',
                'example' => 'Honda',
            ],
            'model' => [
                'description' => 'Vehicle model (optional)',
                'example' => 'Civic',
            ],
            'year' => [
                'description' => 'Vehicle year (optional)',
                'example' => 2020,
            ],
            'color' => [
                'description' => 'Vehicle color (optional)',
                'example' => 'Preto',
            ],
            'fuel_type' => [
                'description' => 'Fuel type: gasoline, diesel, electric, hybrid (optional)',
                'example' => 'Gasolina',
            ],
            'transmission' => [
                'description' => 'Transmission type: automatic, manual',
                'example' => 'automatic',
            ],
            'mileage' => [
                'description' => 'Mileage in kilometers (optional)',
                'example' => 50000,
            ],
            'doors' => [
                'description' => 'Number of doors: 2, 3, 4, 5',
                'example' => 4,
            ],
        ];
    }
}