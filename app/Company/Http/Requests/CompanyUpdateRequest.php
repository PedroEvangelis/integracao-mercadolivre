<?php

namespace App\Company\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CompanyUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $companyId = $this->route('company') ?? $this->user()?->getKey();

        return [
            'name' => 'sometimes|string|max:255',
            'email' => [
                'sometimes',
                'email',
                Rule::unique('companies', 'email')->ignore($companyId),
            ],
            'is_active' => 'sometimes|boolean',
        ];
    }

    public function bodyParameters(): array
    {
        return [
            'name' => [
                'description' => 'Company name',
            ],
            'email' => [
                'description' => 'Company email',
            ],
            'is_active' => [
                'description' => 'Enable/disable company',
            ],
        ];
    }
}