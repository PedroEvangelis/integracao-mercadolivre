<?php

namespace App\Integration\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IntegrationUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'is_active' => 'sometimes|boolean',
        ];
    }

    public function bodyParameters(): array
    {
        return [
            'is_active' => [
                'description' => 'Enable/disable integration',
                'example' => true,
            ],
        ];
    }
}