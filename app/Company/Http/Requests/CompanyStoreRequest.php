<?php

namespace App\Company\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CompanyStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:companies,email',
            'password' => 'required|string|min:8',
        ];
    }

    public function bodyParameters(): array
    {
        return [
            'name' => [
                'description' => 'Company name',
                'example' => 'My Company',
            ],
            'email' => [
                'description' => 'Company email',
                'example' => 'company@example.com',
            ],
            'password' => [
                'description' => 'Password (min 8 chars)',
                'example' => 'password123',
            ],
        ];
    }
}