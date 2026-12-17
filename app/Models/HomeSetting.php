<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeSetting extends Model
{
    protected $fillable = [
        'hero_title',
        'hero_image',
        'hero_media_type',
        'hero_video_url',
        'trust_items',
        'sections',
        'packages',
        'specialists',
        'reviews',
    ];

    protected function casts(): array
    {
        return [
            'trust_items' => 'array',
            'sections' => 'array',
            'packages' => 'array',
            'specialists' => 'array',
            'reviews' => 'array',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        return [
            'hero_title' => 'Emerald Waters of the Gulf of Tonkin, Booking all cruise with best price here',
            'hero_image' => '/img/destinationBg32.webp',
            'hero_media_type' => 'image',
            'hero_video_url' => null,
            'trust_items' => [
                'Money Back Guarantee',
                'Best Price Guaranteed',
                'Customizable By Local Experts',
            ],
            'sections' => [
                'best_sellers' => [
                    'title' => 'Top 10 best seller cruise 2025',
                    'description' => 'Booking a cruise through VNSAILS guarantees both reliability and the best prices on the market.',
                ],
                'halong' => [
                    'title' => 'Cruise tours of Halong Bay',
                    'description' => 'Halong Bay cruises offer a unique way to explore the stunning limestone islands and crystal-clear waters, providing an unforgettable experience.',
                ],
                'lanha' => [
                    'title' => 'Cruise tours of Lanha Bay',
                    'description' => 'Lan Ha Bay, located next to the famous Halong Bay, is a hidden gem known for its tranquil beauty and numerous outdoor activities.',
                ],
                'baitulong' => [
                    'title' => 'Cruise tours of Baitulong Bay',
                    'description' => 'Bai Tu Long Bay is a peaceful and less touristy destination, offering a tranquil escape from the crowds.',
                ],
                'packages' => [
                    'title' => 'Package tour',
                    'description' => "Choose the destinations you love, and we will offer a tailored package tour. Whether you're seeking adventure, relaxation, or cultural exploration, we have the perfect tour for you.",
                    'cta' => 'Contact Now',
                ],
                'blog' => [
                    'title' => 'The essence of Vietnam Ha Long Bay tours',
                    'description' => 'Follow us to track the endless journey of exploring Vietnam:',
                ],
                'reviews' => [
                    'title' => 'Customer reviews',
                ],
                'specialists' => [
                    'title' => 'Our Local Travel Specialists',
                    'description' => "With heart, local insight, and genuine care, we're here to help you craft the perfect Halong Bay cruise experience.",
                    'cta' => 'Contact Now',
                ],
            ],
            'packages' => [
                [
                    'title' => 'Hanoi – Ha Long – Ninh Binh',
                    'image' => null,
                ],
                [
                    'title' => 'Cat Ba Adventure Escape',
                    'image' => null,
                ],
                [
                    'title' => 'Luxury Overnight Retreat',
                    'image' => null,
                ],
            ],
            'specialists' => [
                [
                    'name' => 'Ms. Sunny',
                    'role' => 'Sale',
                    'quote' => 'Welcome to Vietnam! We always greet you with the most wonderful experiences at Ha Long Bay and many other impressive destinations.',
                    'image' => null,
                ],
                [
                    'name' => 'Trinh Teng',
                    'role' => 'Tour Booker',
                    'quote' => 'Tell me your travel style and dates — I’ll match you with the right cruise route, cabin, and pickup from Hanoi or Halong.',
                    'image' => null,
                ],
                [
                    'name' => 'Draco Vu',
                    'role' => 'Tour Booker',
                    'quote' => 'From family trips to honeymoon cruises, I help you book confidently with clear itineraries and the best seasonal tips.',
                    'image' => null,
                ],
                [
                    'name' => 'Suni Duong',
                    'role' => 'Tour Booker',
                    'quote' => 'Looking for Lan Ha Bay or Bai Tu Long? I’ll guide you through options that fit your budget and preferred pace.',
                    'image' => null,
                ],
            ],
            'reviews' => [
                [
                    'name' => 'Alex M',
                    'date' => '2025-02-07',
                    'rating' => 5,
                    'text' => 'A nice getaway for a few days. The food was great at each meal and abundant. The trip manager and all the staff were very friendly and made our trip enjoyable.',
                    'image' => null,
                ],
                [
                    'name' => 'William',
                    'date' => '2025-01-22',
                    'rating' => 5,
                    'text' => 'The staff and service were amazing! The activities both days were also very fun. We would definitely recommend.',
                    'image' => null,
                ],
                [
                    'name' => 'Tan Jiang',
                    'date' => '2025-01-15',
                    'rating' => 5,
                    'text' => 'Great time was had by all — the people, the facilities, activities, food and drink were all fantastic.',
                    'image' => null,
                ],
                [
                    'name' => 'Brent C',
                    'date' => '2024-12-18',
                    'rating' => 5,
                    'text' => 'Everything was excellent and so well organized from the food, activities, check in, accommodations, and the staff was above and beyond.',
                    'image' => null,
                ],
            ],
        ];
    }

    public static function current(): self
    {
        $setting = static::query()->first();
        if ($setting) {
            return $setting;
        }

        return static::query()->create(static::defaults());
    }
}
