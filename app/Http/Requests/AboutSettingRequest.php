<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AboutSettingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'hero_title' => ['nullable', 'string', 'max:255'],
            'hero_subtitle' => ['nullable', 'string', 'max:500'],
            'hero_image' => ['nullable', 'string', 'max:1000'],
            'hero_media_type' => ['nullable', 'string', Rule::in(['image', 'video'])],
            'hero_video_url' => ['nullable', 'string', 'max:1000'],
            'about_block' => ['nullable', 'array'],
            'love_block' => ['nullable', 'array'],
            'mission' => ['nullable', 'array'],
            'why' => ['nullable', 'array'],
            'steps' => ['nullable', 'array'],
            'memory' => ['nullable', 'array'],
            'reviews' => ['nullable', 'array'],
            'top_cruises_title' => ['nullable', 'string', 'max:255'],
            'gallery' => ['nullable', 'array'],
        ];
    }
}
