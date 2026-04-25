<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => 'required|email',
            'password' => 'required',
            'device_name' => 'required|string|max:255',
        ];
    }

    public function bodyParameters(): array
    {
        return [
            'email' => [
                'description' => 'Company email address',
                'example' => 'demo@mlintegration.local',
            ],
            'password' => [
                'description' => 'Company password',
                'example' => 'demo123',
            ],
            'device_name' => [
                'description' => 'Device identifier for token',
                'example' => 'my-app',
            ],
        ];
    }
}