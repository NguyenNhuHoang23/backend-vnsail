<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class HomeSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'hero_title' => ['nullable', 'string', 'max:500'],
            'hero_image' => ['nullable', 'string', 'max:1000'],
            'hero_media_type' => ['nullable', 'string', Rule::in(['image', 'video'])],
            'hero_video_url' => ['nullable', 'string', 'max:1000'],
            'trust_items' => ['nullable', 'array'],
            'trust_items.*' => ['string', 'max:255'],
            'sections' => ['nullable', 'array'],
            'packages' => ['nullable', 'array'],
            'packages.*.title' => ['required', 'string', 'max:255'],
            'packages.*.image' => ['nullable', 'string', 'max:1000'],
            'specialists' => ['nullable', 'array'],
            'specialists.*.name' => ['required', 'string', 'max:120'],
            'specialists.*.role' => ['nullable', 'string', 'max:120'],
            'specialists.*.quote' => ['nullable', 'string'],
            'specialists.*.image' => ['nullable', 'string', 'max:1000'],
            'specialists.*.tiktok_url' => ['nullable', 'string', 'max:1000'],
            'reviews' => ['nullable', 'array'],
            'reviews.*.name' => ['required', 'string', 'max:120'],
            'reviews.*.date' => ['nullable', 'string', 'max:40'],
            'reviews.*.rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'reviews.*.text' => ['nullable', 'string'],
            'reviews.*.image' => ['nullable', 'string', 'max:1000'],
            'reviews.*.tiktok_url' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
