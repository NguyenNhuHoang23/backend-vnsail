<?php

namespace Database\Seeders;

use App\Models\Destination;
use Illuminate\Database\Seeder;

class DestinationSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'name' => 'Bai Tu Long Bay',
                'slug' => 'bai-tu-long-bay',
                'tagline' => 'Less touristy',
                'description' => 'Bai Tu Long Bay offers peaceful limestone scenery and authentic overnight junk experiences — ideal if you want fewer boats and a more intimate bay atmosphere.',
                'highlights' => [
                    'Quieter, less touristy waters',
                    'Scenic limestone karsts & calm routes',
                    'Boutique junk & luxury overnight options',
                    'Great for couples and privacy seekers',
                ],
                'bay_match' => ['bai tu long bay', 'baitulong bay'],
                'cruise_count' => 9,
                'show_on_home' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Ha Long Bay',
                'slug' => 'ha-long-bay',
                'tagline' => 'Popular bay',
                'description' => 'Ha Long Bay, a UNESCO World Heritage Site, is famous for its emerald waters and over 1,600 limestone islands. A cruise here offers kayaking, cave exploring, and local cuisine — a perfect blend of adventure and relaxation.',
                'highlights' => [
                    'UNESCO World Heritage landscape',
                    'Surprise Cave & Titov Island highlights',
                    'Wide choice of overnight luxury cruises',
                    'Easy pickup from Hanoi / Ninh Binh / Halong',
                ],
                'bay_match' => ['ha long bay', 'halong bay'],
                'cruise_count' => 35,
                'show_on_home' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Lan Ha Bay',
                'slug' => 'lan-ha-bay',
                'tagline' => 'More activities outdoor',
                'description' => 'Lan Ha Bay is a quieter neighbor of Ha Long Bay, known for crystal lagoons, Viet Hai Village, kayaking caves, and modern luxury vessels with spa, pool, and balcony cabins.',
                'highlights' => [
                    'Fewer crowds than main Ha Long routes',
                    'Viet Hai Village cycling & beach time',
                    'Bright & Dark Cave kayaking',
                    'Newer luxury cruise fleet options',
                ],
                'bay_match' => ['lan ha bay', 'lanha bay'],
                'cruise_count' => 44,
                'show_on_home' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Ho Chi Minh City',
                'slug' => 'ho-chi-minh-city',
                'tagline' => 'City gateway',
                'description' => 'Ho Chi Minh City is Vietnam’s energetic southern hub — a starting point for Mekong trips and multi-city packages that can connect north to Ha Long Bay cruises.',
                'highlights' => [
                    'Vibrant city culture & food',
                    'Gateway for south Vietnam tours',
                    'Easy flight connections to Hanoi/Ha Long',
                    'Combine city + cruise packages',
                ],
                'bay_match' => [],
                'cruise_count' => 0,
                'show_on_home' => false,
                'sort_order' => 4,
            ],
            [
                'name' => 'Mekong River',
                'slug' => 'mekong-river',
                'tagline' => 'Delta adventure',
                'description' => 'The Mekong River delta offers floating markets, riverside villages, and boat journeys that pair beautifully with longer Vietnam itineraries including northern bay cruises.',
                'highlights' => [
                    'Floating markets & local life',
                    'Boat trips through canals',
                    'Fresh tropical fruits & cuisine',
                    'Great add-on before/after bay cruises',
                ],
                'bay_match' => [],
                'cruise_count' => 0,
                'show_on_home' => false,
                'sort_order' => 5,
            ],
            [
                'name' => 'Phu Quoc',
                'slug' => 'phu-quoc',
                'tagline' => 'Island escape',
                'description' => 'Phu Quoc is Vietnam’s tropical island paradise with turquoise beaches, snorkelling, and resort stays — perfect to combine with a Ha Long cruise on a longer holiday.',
                'highlights' => [
                    'White-sand beaches',
                    'Snorkelling & island hopping',
                    'Resort and nightlife options',
                    'Ideal multi-destination packages',
                ],
                'bay_match' => [],
                'cruise_count' => 0,
                'show_on_home' => false,
                'sort_order' => 6,
            ],
            [
                'name' => 'Danang',
                'slug' => 'danang',
                'tagline' => 'Central coast',
                'description' => 'Da Nang blends beach city energy with nearby heritage sites like Hoi An and Hue — a strong central Vietnam stop before or after a northern cruise.',
                'highlights' => [
                    'My Khe beach & Dragon Bridge',
                    'Near Hoi An Ancient Town',
                    'Great food and nightlife',
                    'Convenient domestic flights',
                ],
                'bay_match' => [],
                'cruise_count' => 0,
                'show_on_home' => false,
                'sort_order' => 7,
            ],
            [
                'name' => 'Nha Trang',
                'slug' => 'nha-trang',
                'tagline' => 'Coastal city',
                'description' => 'Nha Trang is a lively coastal city known for bay islands, diving, and beach resorts — another popular stop when building a Vietnam package route.',
                'highlights' => [
                    'Island hopping in the bay',
                    'Diving and water sports',
                    'Beachfront resorts',
                    'Easy combine with north/south trips',
                ],
                'bay_match' => [],
                'cruise_count' => 0,
                'show_on_home' => false,
                'sort_order' => 8,
            ],
        ];

        foreach ($items as $item) {
            Destination::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'name' => $item['name'],
                    'tagline' => $item['tagline'],
                    'description' => $item['description'],
                    'image' => null,
                    'highlights' => $item['highlights'],
                    'bay_match' => $item['bay_match'],
                    'cruise_count' => $item['cruise_count'],
                    'show_on_home' => $item['show_on_home'],
                    'sort_order' => $item['sort_order'],
                    'is_active' => true,
                ],
            );
        }
    }
}
