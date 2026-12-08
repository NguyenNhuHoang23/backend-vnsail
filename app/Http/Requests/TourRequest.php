<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TourRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $tourId = $this->route('tour')?->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('tours', 'slug')->ignore($tourId),
            ],
            'bay' => ['required', 'string', 'max:255'],
            'pickup' => ['nullable', 'string', 'max:255'],
            'price' => ['nullable', 'integer', 'min:0'],
            'seed' => ['nullable', 'integer', 'min:0'],
            'prompt' => ['nullable', 'string', 'max:1000'],
            'duration' => ['required', 'string', Rule::in(['Day tour', 'Overnight Tour'])],
            'sea_route' => ['nullable', 'string', 'max:255'],
            'category' => ['required', 'string', Rule::in(['best-seller', 'package', 'regular'])],
            'rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'cabins' => ['nullable', 'integer', 'min:0'],
            'available_seats' => ['required', 'integer', 'min:0', 'max:10000'],
            'reviews' => ['nullable', 'integer', 'min:0'],
            'overview' => ['nullable', 'string'],
            'cover_image' => ['nullable', 'string', 'max:1000'],
            'gallery_images' => ['nullable', 'array'],
            'gallery_images.*' => ['string', 'max:1000'],
            'map_image' => ['nullable', 'string', 'max:1000'],
            'amenities' => ['nullable', 'array'],
            'amenities.*' => ['string', 'max:255'],
            'types' => ['nullable', 'array'],
            'types.*' => ['string', 'max:255'],
            'activities' => ['nullable', 'array'],
            'activities.*' => ['string', 'max:255'],
            'highlights' => ['nullable', 'array'],
            'highlights.*' => ['string'],
            'included' => ['nullable', 'array'],
            'included.*' => ['string'],
            'excluded' => ['nullable', 'array'],
            'excluded.*' => ['string'],
            'facilities' => ['nullable', 'array'],
            'facilities.*' => ['string', 'max:255'],
            'itinerary_2d1n' => ['nullable', 'array'],
            'itinerary_2d1n.*.title' => ['required_with:itinerary_2d1n', 'string', 'max:255'],
            'itinerary_2d1n.*.items' => ['nullable', 'array'],
            'itinerary_2d1n.*.items.*' => ['string'],
            'itinerary_3d2n' => ['nullable', 'array'],
            'itinerary_3d2n.*.title' => ['required_with:itinerary_3d2n', 'string', 'max:255'],
            'itinerary_3d2n.*.items' => ['nullable', 'array'],
            'itinerary_3d2n.*.items.*' => ['string'],
            'rooms' => ['nullable', 'array'],
            'rooms.*.id' => ['required_with:rooms', 'string', 'max:100'],
            'rooms.*.name' => ['required_with:rooms', 'string', 'max:255'],
            'rooms.*.pax' => ['required_with:rooms', 'integer', 'min:1', 'max:20'],
            'rooms.*.size' => ['nullable', 'string', 'max:100'],
            'rooms.*.feature' => ['nullable', 'string', 'max:255'],
            'rooms.*.price' => ['required_with:rooms', 'integer', 'min:0'],
            'faqs' => ['nullable', 'array'],
            'faqs.*.q' => ['required_with:faqs', 'string'],
            'faqs.*.a' => ['required_with:faqs', 'string'],
            'is_published' => ['sometimes', 'boolean'],
        ];
    }
}
