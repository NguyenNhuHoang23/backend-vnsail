<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutSetting extends Model
{
    protected $fillable = [
        'hero_title',
        'hero_subtitle',
        'hero_image',
        'hero_media_type',
        'hero_video_url',
        'about_block',
        'love_block',
        'mission',
        'why',
        'steps',
        'memory',
        'reviews',
        'top_cruises_title',
        'gallery',
    ];

    protected function casts(): array
    {
        return [
            'about_block' => 'array',
            'love_block' => 'array',
            'mission' => 'array',
            'why' => 'array',
            'steps' => 'array',
            'memory' => 'array',
            'reviews' => 'array',
            'gallery' => 'array',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        return [
            'hero_title' => 'We are VNSAILS',
            'hero_subtitle' => 'Unlock the Magic of Halong Bay We Guide the Way!',
            'hero_image' => '/img/destinationBg32.webp',
            'hero_media_type' => 'image',
            'hero_video_url' => null,
            'about_block' => [
                'title' => 'About us',
                'badge' => 'All VNSAILS About',
                'image' => '/img/image_1863.webp',
                'paragraphs' => [
                    'VNSAILS is one of the most trusted Vietnam yachting & cruise platforms, offering travelers the easiest way to book cruises to Ha Long Bay — the UNESCO World Heritage Site.',
                    'As you visit our website, get ready for a virtual adventure through hundreds of luxury cruises, where we will show you the best part of Ha Long Bay.',
                ],
            ],
            'love_block' => [
                'title' => 'We love what we do!',
                'image' => '/img/image_1864.webp',
                'paragraphs' => [
                    "We're proud of the breathtaking landscape and culture of Ha Long Bay Vietnam, so we do our best to ensure you will love it while traveling with us. At VNSAILS, we have an enthusiastic team that always pays attention to the smallest details of service to maximize customer satisfaction.",
                    'At the moment you contact us, our consultant will assist you with well-trained skills for the best suggestions. Your bookings will be carefully processed — and more importantly, there is no hassle while you proceed with your cruise bookings.',
                ],
            ],
            'mission' => [
                'title' => 'Our mission',
                'text' => 'Our mission is simple: To make booking your perfect Ha Long Bay cruise easy, reliable, and perfectly suited to your preferences and budget.',
                'image' => '/img/destinationBg32.webp',
            ],
            'why' => [
                'title' => 'Why choose us?',
                'center_text' => 'Trusted local experts for Ha Long Bay cruises',
                'left_image' => '/img/image_1863.webp',
                'right_image' => '/img/image_1864.webp',
                'items' => [
                    [
                        'title' => 'Low Price Guarantee',
                        'text' => 'We are confident we have the best prices, a reflection of our transparent and fair pricing policy. You can be assured that the price you see is the price you get, with no hidden fees or surprises.',
                    ],
                    [
                        'title' => 'Comprehensive Cruise Listings',
                        'text' => "When browsing our Ha Long Bay cruise listings, rest assured you're viewing the finest the bay has to offer. We meticulously vet our partners, prioritizing your safety, security, and overall experience.",
                    ],
                    [
                        'title' => 'Special Deals and Gifts',
                        'text' => 'Special deals and unique gifts for our customers are available at any time of the year. Free car service to airport, high-speed SIM card internet, well-designed T-shirts or Hanoi free private tour guide are also offered frequently.',
                    ],
                    [
                        'title' => 'Information Protected',
                        'text' => "We understand the importance of your security online, which is why we've invested in up-to-date protection programs on our website to safeguard your personal information and browsing experience.",
                    ],
                    [
                        'title' => 'Cruise Experts',
                        'text' => 'We have built long-term relationships with hundreds of prestigious cruise companies. Our qualified staff will give you recommendations so you can make the right choice with confidence.',
                    ],
                    [
                        'title' => 'Enthusiastic Staff',
                        'text' => "Your Ha Long Bay adventure deserves to be extraordinary. Our team isn't just skilled — they're passionate about this beautiful place and deeply care about making your experience unforgettable.",
                    ],
                ],
            ],
            'steps' => [
                'title' => 'Get ready for an amazing Ha Long Bay cruise adventure!',
                'footer' => 'Get assistance when you need it. Our VNSAILS team is here to answer your questions and provide support before, during, and after your trip!',
                'cta' => 'Contact Now',
                'items' => [
                    [
                        'step' => '01',
                        'title' => 'Explore & Choose',
                        'text' => 'Browse our curated selection or use filters to find cruises matching your criteria.',
                    ],
                    [
                        'step' => '02',
                        'title' => 'Request or Inquire',
                        'text' => 'Fill out a short form or contact us with your chosen cruise and dates.',
                    ],
                    [
                        'step' => '03',
                        'title' => 'Get Personalized Offer & Confirm',
                        'text' => "We'll check availability, provide a detailed quote, and answer questions. Confirm your booking.",
                    ],
                    [
                        'step' => '04',
                        'title' => 'Prepare & Enjoy',
                        'text' => 'Receive your booking confirmation and all necessary details for a smooth trip.',
                    ],
                ],
            ],
            'memory' => [
                'title' => "Our team is more than just travel experts, we're memory makers",
                'image' => '/img/image_1863.webp',
                'cta' => 'Chat with us',
                'paragraphs' => [
                    'VNSAILS is proud to offer unforgettable adventures across Northern Vietnam, specializing in Ha Long Bay cruise tours and tailored yachting experiences. We treat every guest like family, creating not just trips, but lasting memories.',
                    "Whether you're an intrepid backpacker, a family seeking comfort, or a luxury traveler craving authenticity, we tailor each experience to your rhythm — with passionate guides and heartfelt service.",
                ],
            ],
            'reviews' => [
                'title' => 'Customer reviews',
                'items' => [
                    [
                        'name' => 'Alex M',
                        'text' => 'A nice getaway for a few days. The food was great at each meal and abundant. The trip manager and all the staff were very friendly and made our trip enjoyable.',
                    ],
                    [
                        'name' => 'Brent C',
                        'text' => 'Everything was excellent and so well organized from the food, activities, check in, accommodations, and the staff was above and beyond — kudos!!!',
                    ],
                    [
                        'name' => 'Carolyn R',
                        'text' => 'Luxurious boat and first class service from all the crew. Large cabins with bath and balcony, sun deck for cocktails and morning Tai Chi.',
                    ],
                    [
                        'name' => 'María José',
                        'text' => 'Everything was awesome, Tim is the best in service!! The bed and the jacuzzi are some pleasant way to enjoy the vacation.',
                    ],
                ],
            ],
            'top_cruises_title' => 'Our Top 5 Cruises',
            'gallery' => [
                'title' => 'Happy moments',
                'images' => [
                    '/img/destinationBg32.webp',
                    '/img/image_1863.webp',
                    '/img/image_1864.webp',
                    '/img/destinationBg.webp',
                    '/img/destinationBg32.webp',
                    '/img/image_1863.webp',
                    '/img/image_1864.webp',
                    '/img/destinationBg.webp',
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
