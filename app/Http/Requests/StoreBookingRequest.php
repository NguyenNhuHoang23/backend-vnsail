<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    private function bookingToday(): string
    {
        return now('Asia/Ho_Chi_Minh')->toDateString();
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'departure_date.after_or_equal' => 'Departure date must be today or later.',
            'end_date.after_or_equal' => 'End date must be today or later and on or after the departure date.',
            'phone.regex' => 'Please enter a valid phone number.',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'tour_id' => ['nullable', 'integer', 'exists:tours,id'],
            'tour_slug' => ['nullable', 'string', 'max:255'],
            'tour_name' => ['nullable', 'string', 'max:255'],
            'tour_option' => ['nullable', 'string', 'max:50'],
            'rooms' => ['nullable', 'array'],
            'rooms.*.id' => ['nullable', 'string', 'max:100'],
            'rooms.*.name' => ['nullable', 'string', 'max:255'],
            'rooms.*.qty' => ['nullable', 'integer', 'min:1', 'max:20'],
            'rooms.*.pax' => ['nullable', 'integer', 'min:1', 'max:20'],
            'rooms.*.price' => ['nullable', 'integer', 'min:0'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => [
                'required',
                'string',
                'max:50',
                'regex:/^[+\d][\d\s().-]*$/',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $digits = preg_replace('/\D+/', '', (string) $value) ?? '';
                    if (strlen($digits) < 8 || strlen($digits) > 15) {
                        $fail('Please enter a valid phone number.');
                    }
                },
            ],
            'adults' => ['required', 'integer', 'min:1', 'max:50'],
            'children' => ['nullable', 'integer', 'min:0', 'max:50'],
            'infants' => ['nullable', 'integer', 'min:0', 'max:50'],
            'pax_label' => ['nullable', 'string', 'max:255'],
            'pickup' => ['required', 'string', 'max:255'],
            'departure_date' => ['required', 'date', 'after_or_equal:'.$this->bookingToday()],
            'pickup_bus' => ['required', 'string', 'max:255'],
            'pickup_address' => ['required', 'string', 'max:255'],
            'dropoff' => ['required', 'string', 'max:255'],
            'end_date' => ['required', 'date', 'after_or_equal:departure_date', 'after_or_equal:'.$this->bookingToday()],
            'dropoff_bus' => ['required', 'string', 'max:255'],
            'dropoff_address' => ['required', 'string', 'max:255'],
            'messenger' => ['nullable', 'string', 'max:5000'],
            'total_price' => ['nullable', 'integer', 'min:0'],
            'website' => ['nullable', 'string', 'max:255'], // honeypot
            'status' => ['prohibited'],
        ];
    }
}
