<?php

namespace App\Integration\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IntegrationAuthUrlRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'provider' => 'required|in:ml,olx',
        ];
    }

    public function bodyParameters(): array
    {
        return [
            'provider' => [
                'description' => 'Marketplace provider: ml (Mercado Livre) or olx (OLX)',
                'example' => 'ml',
            ],
        ];
    }
}