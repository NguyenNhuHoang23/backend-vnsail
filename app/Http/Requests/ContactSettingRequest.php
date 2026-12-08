<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'phone' => ['nullable', 'string', 'max:50'],
            'whatsapp' => ['nullable', 'string', 'max:100'],
            'zalo' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'facebook_url' => ['nullable', 'string', 'max:500'],
            'instagram_url' => ['nullable', 'string', 'max:500'],
            'tiktok_url' => ['nullable', 'string', 'max:500'],
            'offices' => ['nullable', 'array'],
            'offices.*.city' => ['required_with:offices', 'string', 'max:120'],
            'offices.*.addresses' => ['nullable', 'array'],
            'offices.*.addresses.*.line' => ['required', 'string', 'max:500'],
            'offices.*.addresses.*.phone' => ['nullable', 'string', 'max:50'],
            'payment_methods' => ['nullable', 'array', 'max:24'],
            'payment_methods.*.name' => ['required', 'string', 'max:80'],
            'payment_methods.*.image_url' => ['nullable', 'string', 'max:500'],
        ];
    }
}
