<?php

namespace Database\Seeders;

use App\Models\Tour;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TourSeeder extends Seeder
{
    public function run(): void
    {
        foreach ($this->tours() as $tour) {
            $slug = $tour['slug'] ?? Str::slug($tour['name']);

            Tour::query()->updateOrCreate(
                ['slug' => $slug],
                $this->withDetailDefaults($tour, $slug),
            );
        }
    }

    /**
     * @param  array<string, mixed>  $tour
     * @return array<string, mixed>
     */
    private function withDetailDefaults(array $tour, string $slug): array
    {
        $name = $tour['name'];
        $bay = $tour['bay'];
        $price = $tour['price'] ?? null;
        $base = $price ?? 175;
        $seed = (int) ($tour['seed'] ?? 100);

        return array_merge([
            'name' => $name,
            'slug' => $slug,
            'bay' => $bay,
            'pickup' => $tour['pickup'] ?? 'Hanoi Old Quarters',
            'price' => $price,
            'seed' => $seed,
            'prompt' => $tour['prompt'] ?? "{$name} cruise {$bay} Vietnam",
            'duration' => $tour['duration'] ?? 'Overnight Tour',
            'sea_route' => $tour['sea_route'] ?? "Hanoi → {$bay} → Hanoi",
            'category' => $tour['category'] ?? 'regular',
            'rating' => $tour['rating'] ?? min(5, max(3, 3 + ($seed % 3))),
            'cabins' => $tour['cabins'] ?? (18 + ($seed % 12)),
            'reviews' => $tour['reviews'] ?? (400 + (($seed * 7) % 1200)),
            'overview' => $tour['overview'] ?? "{$name} redefines luxury in {$bay} by merging comfort with authentic Vietnam coastal scenery. Spacious suites, attentive service, and curated activities create an unforgettable overnight experience on emerald waters.",
            'cover_image' => $tour['cover_image'] ?? null,
            'gallery_images' => $tour['gallery_images'] ?? [],
            'amenities' => $tour['amenities'] ?? ['Balcony', 'Bar', 'Spa'],
            'types' => $tour['types'] ?? ['Family', 'Friends'],
            'activities' => $tour['activities'] ?? ['Bamboo boat', 'Cave dining'],
            'highlights' => $tour['highlights'] ?? [
                'Complimentary hotel pickup and drop-off in Hanoi\'s Old Quarter.',
                "Explore highlights of {$bay}, including swimming and kayaking.",
                'Visit renowned caves and limestone landmarks with a local guide.',
                'Enjoy Vietnamese and international cuisine onboard with sundeck views.',
            ],
            'included' => $tour['included'] ?? [
                'Welcome Drink',
                'Cruise Itinerary and Program | Kayaking or Sampan Boat',
                'Entrance and Sightseeing Fees for mentioned visits',
                'In-house English-speaking Tour Guide',
                'Luxurious Cabins and Suites with A/C',
                'Vietnamese and International Lunch and Dinner',
                'Continental breakfast',
                'Insurance, Taxes and Service Charges',
            ],
            'excluded' => $tour['excluded'] ?? [
                'Beverages, Tips and Personal Expenses',
                'All other services not clearly mentioned above',
            ],
            'facilities' => $tour['facilities'] ?? [
                'Free Wi-Fi',
                'Restaurant - Cuisine',
                'Accommodation',
                'Activity',
                'Bus transfer',
                'Food',
                'Balcony',
                'Bar',
                'Spa',
            ],
            'itinerary_2d1n' => $tour['itinerary_2d1n'] ?? (
                ($tour['duration'] ?? 'Overnight Tour') === 'Day tour'
                    ? $this->defaultItineraryDay($bay)
                    : $this->defaultItinerary2d1n($bay)
            ),
            'itinerary_3d2n' => $tour['itinerary_3d2n'] ?? (
                ($tour['duration'] ?? 'Overnight Tour') === 'Day tour'
                    ? []
                    : $this->defaultItinerary3d2n($bay)
            ),
            'rooms' => $tour['rooms'] ?? $this->defaultRooms($base),
            'faqs' => $tour['faqs'] ?? $this->defaultFaqs(),
            'is_published' => $tour['is_published'] ?? true,
        ], array_intersect_key($tour, array_flip([
            'name', 'bay', 'pickup', 'price', 'seed', 'prompt', 'duration', 'sea_route',
            'category', 'rating', 'cabins', 'reviews', 'overview', 'cover_image',
            'gallery_images', 'amenities', 'types', 'activities', 'highlights',
            'included', 'excluded', 'facilities', 'itinerary_2d1n', 'itinerary_3d2n',
            'rooms', 'faqs', 'is_published',
        ])));
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function tours(): array
    {
        return [
            // Best sellers
            [
                'slug' => 'rita-cruise-tour',
                'name' => 'Rita Cruise Tour',
                'bay' => 'Lan Ha Bay',
                'pickup' => 'Hanoi, Ninh Binh, Halong',
                'price' => 155,
                'seed' => 101,
                'prompt' => 'Rita luxury cruise ship Lan Ha Bay Vietnam overnight tour sunset',
                'category' => 'best-seller',
                'types' => ['Family', 'Friends', 'Honey couple'],
                'activities' => ['Bamboo boat', 'Cave dining', 'Cooking Class'],
                'amenities' => ['Balcony', 'Bar', 'Spa'],
            ],
            [
                'slug' => 'capella-cruise-tour',
                'name' => 'Capella Cruise Tour',
                'bay' => 'Lan Ha Bay',
                'pickup' => 'Hanoi, Ninh Binh, Halong City',
                'price' => 225,
                'seed' => 102,
                'prompt' => 'Capella modern white luxury cruise Ha Long Bay Vietnam evening lights',
                'category' => 'best-seller',
                'types' => ['Family', 'Friends', 'Honey couple'],
                'activities' => ['Bamboo boat', 'Cave dining', 'Cooking Class'],
                'amenities' => ['Balcony', 'Bar', 'Spa'],
            ],
            [
                'slug' => 'heritage-cruise-binh-chuan',
                'name' => 'Heritage Cruise Binh Chuan',
                'bay' => 'Lan Ha Bay',
                'pickup' => 'Hanoi, Ninh Binh, Halong City',
                'price' => 216,
                'seed' => 103,
                'prompt' => 'Heritage luxury cruise ship Vietnam bay limestone cliffs golden hour',
                'category' => 'best-seller',
                'types' => ['Family', 'Friends', 'Honey couple'],
                'activities' => ['Bamboo boat', 'Cave dining', 'Cooking Class'],
                'amenities' => ['Balcony', 'Bar', 'Spa'],
            ],
            [
                'slug' => 'nostalgia-cruise-tour',
                'name' => 'Nostalgia Cruise Tour',
                'bay' => 'Lan Ha Bay',
                'pickup' => 'Hanoi, Ninh Binh, Halong City',
                'price' => 194,
                'seed' => 104,
                'prompt' => 'elegant wooden nostalgia cruise junk boat Ha Long Bay Vietnam',
                'category' => 'best-seller',
                'types' => ['Family', 'Friends', 'Honey couple'],
                'activities' => ['Bamboo boat', 'Cave dining', 'Cooking Class'],
                'amenities' => ['Balcony', 'Bar', 'Spa'],
            ],
            [
                'slug' => 'peony-cruise',
                'name' => 'Peony Cruise',
                'bay' => 'Lan Ha Bay',
                'pickup' => 'Hanoi, Ninh Binh, Halong',
                'price' => 166,
                'seed' => 105,
                'prompt' => 'Peony white cruise ship sailing emerald bay Vietnam tropical islands',
                'category' => 'best-seller',
                'types' => ['Family', 'Friends', 'Honey couple'],
                'activities' => ['Bamboo boat', 'Cave dining', 'Cooking Class'],
                'amenities' => ['Balcony', 'Bar', 'Spa'],
            ],
            [
                'slug' => 'mon-cheri-cruise-tour',
                'name' => 'Mon Cheri Cruise Tour',
                'bay' => 'Lan Ha Bay',
                'pickup' => 'Hanoi, Ninh Binh, Halong City',
                'price' => 181,
                'seed' => 106,
                'prompt' => 'Mon Cheri boutique cruise ship Lan Ha Bay Vietnam luxury deck pool',
                'category' => 'best-seller',
                'types' => ['Family', 'Friends', 'Honey couple'],
                'activities' => ['Bamboo boat', 'Cave dining', 'Cooking Class'],
                'amenities' => ['Balcony', 'Bar', 'Spa'],
            ],
            [
                'slug' => 'paradise-elegance-cruise',
                'name' => 'Paradise Elegance Cruise',
                'bay' => 'Ha Long Bay',
                'pickup' => 'Hanoi, Ninh Binh, Halong',
                'price' => 182,
                'seed' => 107,
                'prompt' => 'Paradise Elegance 5 star cruise Ha Long Bay Vietnam night lights',
                'category' => 'best-seller',
                'sea_route' => 'Hanoi → Ha Long Bay → Hanoi',
                'types' => ['Family', 'Friends', 'Honey couple'],
                'activities' => ['Bamboo boat', 'Cave dining', 'Cooking Class'],
                'amenities' => ['Balcony', 'Bar', 'Spa'],
            ],
            [
                'slug' => 'indochina-sails-cruise-tour',
                'name' => 'Indochina Sails Cruise Tour',
                'bay' => 'Ha Long Bay',
                'pickup' => 'Hanoi, Ninh Binh, Halong City',
                'price' => 175,
                'seed' => 108,
                'prompt' => 'Indochina Sails traditional junk cruise Ha Long Bay Vietnam',
                'category' => 'best-seller',
                'sea_route' => 'Hanoi → Ha Long Bay → Hanoi',
                'types' => ['Family', 'Friends', 'Honey couple'],
                'activities' => ['Bamboo boat', 'Cave dining', 'Cooking Class'],
                'amenities' => ['Balcony', 'Bar', 'Spa'],
            ],

            // Ha Long extras
            [
                'slug' => 'athena-royal-cruise-tour',
                'name' => 'Athena Royal Cruise Tour',
                'bay' => 'Ha Long Bay',
                'pickup' => 'Hanoi, Ninh Binh, Halong City',
                'price' => 173,
                'seed' => 201,
                'prompt' => 'Athena Royal cruise ship Ha Long Bay Vietnam luxury overnight',
                'category' => 'best-seller',
                'sea_route' => 'Hanoi → Ha Long Bay → Hanoi',
                'types' => ['Family', 'Private cruise'],
                'activities' => ['Cave dining', 'BBQ on beach', 'Bamboo boat'],
                'amenities' => ['Balcony', 'Jacuzzi', 'Spa'],
            ],
            [
                'slug' => 'athena-luxury-cruise-tour',
                'name' => 'Athena Luxury Cruise Tour',
                'bay' => 'Ha Long Bay',
                'pickup' => 'Hanoi, Ninh Binh, Halong City',
                'price' => 167,
                'seed' => 202,
                'prompt' => 'Athena Luxury cruise Ha Long Bay Vietnam spa pool deck view',
                'category' => 'regular',
                'sea_route' => 'Hanoi → Ha Long Bay → Hanoi',
                'types' => ['Family', 'Private cruise'],
                'activities' => ['Cave dining', 'BBQ on beach', 'Bamboo boat'],
                'amenities' => ['Balcony', 'Jacuzzi', 'Spa'],
            ],
            [
                'slug' => 'alisa-premier-cruise-tour',
                'name' => 'Alisa Premier Cruise Tour',
                'bay' => 'Ha Long Bay',
                'pickup' => 'Hanoi, Ninh Binh, Halong City',
                'price' => 166,
                'seed' => 203,
                'prompt' => 'Alisa Premier cruise Ha Long Bay Vietnam limestone karst morning',
                'category' => 'regular',
                'sea_route' => 'Hanoi → Ha Long Bay → Hanoi',
                'types' => ['Family', 'Private cruise'],
                'activities' => ['Cave dining', 'BBQ on beach', 'Bamboo boat'],
                'amenities' => ['Balcony', 'Jacuzzi', 'Spa'],
            ],

            // Lan Ha
            [
                'slug' => 'indochina-cruise-tour',
                'name' => 'Indochina Cruise Tour',
                'bay' => 'Lan Ha Bay',
                'pickup' => 'Hanoi, Ninh Binh, Halong City',
                'price' => 169,
                'seed' => 301,
                'prompt' => 'Indochina cruise Lan Ha Bay Vietnam kayaking limestone islands',
                'category' => 'regular',
                'types' => ['Friends', 'Party cruise'],
                'activities' => ['Bamboo boat', 'BBQ on beach', 'Bicycle tour'],
                'amenities' => ['Balcony', 'Jacuzzi', 'Pool', 'Spa'],
            ],
            [
                'slug' => 'the-catba-catamaran-cruise-tour',
                'name' => 'The CatBa Catamaran Cruise Tour',
                'bay' => 'Lan Ha Bay',
                'pickup' => 'Hanoi, Ninh Binh, Halong City',
                'price' => null,
                'seed' => 302,
                'prompt' => 'Cat Ba catamaran sailing Lan Ha Bay Vietnam clear blue water',
                'duration' => 'Day tour',
                'category' => 'regular',
                'types' => ['Friends', 'Party cruise'],
                'activities' => ['Bamboo boat', 'BBQ on beach', 'Bicycle tour'],
                'amenities' => ['Jacuzzi', 'Pool'],
            ],
            [
                'slug' => 'rita-cruise-tour-lan-ha',
                'name' => 'Rita Cruise Tour (Lan Ha)',
                'bay' => 'Lan Ha Bay',
                'pickup' => 'Hanoi, Ninh Binh, Halong',
                'price' => 155,
                'seed' => 303,
                'prompt' => 'Rita cruise Lan Ha Bay Vietnam overnight luxury cabin balcony',
                'category' => 'regular',
                'types' => ['Friends', 'Party cruise'],
                'activities' => ['Bamboo boat', 'BBQ on beach', 'Bicycle tour'],
                'amenities' => ['Balcony', 'Jacuzzi', 'Pool', 'Spa'],
            ],
            [
                'slug' => 'sea-star-cruise-tour',
                'name' => 'Sea Star Cruise Tour',
                'bay' => 'Ha Long Bay, Lan Ha Bay',
                'pickup' => 'Hanoi, Ninh Binh, Halong City',
                'price' => 220,
                'seed' => 304,
                'prompt' => 'Sea Star luxury cruise Lan Ha Bay Vietnam sunset dinner deck',
                'category' => 'regular',
                'types' => ['Friends', 'Party cruise'],
                'activities' => ['Bamboo boat', 'BBQ on beach', 'Bicycle tour'],
                'amenities' => ['Balcony', 'Jacuzzi', 'Pool', 'Spa'],
            ],

            // Bai Tu Long
            [
                'slug' => 'signature-royal-cruise-tour',
                'name' => 'Signature Royal Cruise Tour',
                'bay' => 'Bai Tu Long Bay',
                'pickup' => 'Hanoi, Ninh Binh, Halong City',
                'price' => 156,
                'seed' => 401,
                'prompt' => 'Signature Royal cruise Bai Tu Long Bay Vietnam quiet limestone islands',
                'category' => 'regular',
                'sea_route' => 'Hanoi → Bai Tu Long Bay → Hanoi',
                'types' => ['Honey couple', 'Private cruise'],
                'activities' => ['Cave dining', 'Fish massage'],
                'amenities' => ['Balcony', 'Jacuzzi'],
            ],
            [
                'slug' => 'signature-ha-long-cruise-tour',
                'name' => 'Signature Ha Long Cruise Tour',
                'bay' => 'Bai Tu Long Bay',
                'pickup' => 'Hanoi, Ninh Binh, Halong City',
                'price' => 149,
                'seed' => 402,
                'prompt' => 'Signature Ha Long cruise Bai Tu Long Bay Vietnam peaceful waters',
                'category' => 'regular',
                'sea_route' => 'Hanoi → Bai Tu Long Bay → Hanoi',
                'types' => ['Honey couple', 'Private cruise'],
                'activities' => ['Cave dining', 'Fish massage'],
                'amenities' => ['Balcony', 'Jacuzzi'],
            ],
            [
                'slug' => 'lamour-junk-cruise-tour',
                'name' => 'Lamour Junk Cruise Tour',
                'bay' => 'Bai Tu Long Bay',
                'pickup' => 'Hanoi, Ninh Binh, Halong City',
                'price' => 333,
                'seed' => 403,
                'prompt' => 'Lamour romantic junk cruise Bai Tu Long Bay Vietnam candlelight dinner',
                'category' => 'regular',
                'sea_route' => 'Hanoi → Bai Tu Long Bay → Hanoi',
                'types' => ['Honey couple', 'Private cruise'],
                'activities' => ['Cave dining', 'Fish massage'],
                'amenities' => ['Balcony', 'Jacuzzi'],
            ],
            [
                'slug' => 'dragons-pearl-junk-cruise-tour',
                'name' => "Dragon's Pearl Junk Cruise Tour",
                'bay' => 'Bai Tu Long Bay',
                'pickup' => 'Hanoi, Ninh Binh, Halong City',
                'price' => 180,
                'seed' => 404,
                'prompt' => 'Dragon Pearl traditional junk Bai Tu Long Bay Vietnam emerald sea',
                'category' => 'regular',
                'sea_route' => 'Hanoi → Bai Tu Long Bay → Hanoi',
                'types' => ['Honey couple', 'Private cruise'],
                'activities' => ['Cave dining', 'Fish massage'],
                'amenities' => ['Balcony', 'Jacuzzi'],
            ],

            // Day / package tours
            [
                'slug' => 'ha-long-bay-day-cruise-express',
                'name' => 'Ha Long Bay Day Cruise Express',
                'bay' => 'Ha Long Bay',
                'pickup' => 'Hanoi, Halong City',
                'price' => 89,
                'seed' => 501,
                'prompt' => 'day cruise Ha Long Bay Vietnam limestone islands turquoise water',
                'duration' => 'Day tour',
                'category' => 'package',
                'types' => ['Family', 'Friends'],
                'activities' => ['Bamboo boat', 'Cave dining'],
                'amenities' => ['Bar', 'Balcony'],
            ],
            [
                'slug' => 'lan-ha-bay-day-adventure',
                'name' => 'Lan Ha Bay Day Adventure',
                'bay' => 'Lan Ha Bay',
                'pickup' => 'Hanoi, Ninh Binh, Halong City',
                'price' => 99,
                'seed' => 502,
                'prompt' => 'day adventure Lan Ha Bay kayaking Vietnam emerald sea',
                'duration' => 'Day tour',
                'category' => 'package',
                'types' => ['Friends', 'Party cruise'],
                'activities' => ['BBQ on beach', 'Bicycle tour', 'Fish massage'],
                'amenities' => ['Bar'],
            ],
            [
                'slug' => 'bai-tu-long-quiet-day-tour',
                'name' => 'Bai Tu Long Quiet Day Tour',
                'bay' => 'Bai Tu Long Bay',
                'pickup' => 'Hanoi, Halong City',
                'price' => 110,
                'seed' => 503,
                'prompt' => 'quiet day tour Bai Tu Long Bay Vietnam peaceful limestone',
                'duration' => 'Day tour',
                'category' => 'package',
                'sea_route' => 'Hanoi → Bai Tu Long Bay → Hanoi',
                'types' => ['Family', 'Honey couple'],
                'activities' => ['Bamboo boat', 'Cooking Class'],
                'amenities' => ['Balcony'],
            ],
        ];
    }

    /**
     * @return list<array{title: string, items: list<string>}>
     */
    private function defaultItineraryDay(string $bay): array
    {
        return \App\Models\Tour::defaultDayTourItinerary($bay);
    }

    /**
     * @return list<array{title: string, items: list<string>}>
     */
    private function defaultItinerary2d1n(string $bay): array
    {
        return [
            [
                'title' => 'DAY 1: HANOI - '.strtoupper($bay),
                'items' => [
                    '07:45-08:30 | Our bus will pick you up from your hotel in Hanoi Old Quarters.',
                    '11:45 – 12:00 | Boarding – enjoy welcome drink, cruise briefing and safety instructions.',
                    '13:15 – 14:00 | Lunch while cruising towards the bay.',
                    '14:00 – 16:00 | Cruise through quiet scenic areas of the bay.',
                    '16:00 | Visit a renowned cave or swimming spot.',
                    '19:30 | Dinner is served.',
                    '22:30 | End of program for Day 1.',
                ],
            ],
            [
                'title' => 'DAY 2: '.strtoupper($bay).' - HANOI',
                'items' => [
                    '06:00 | Continental breakfast served in the restaurant.',
                    '06:30 | Enjoy Tai Chi lesson on the sundeck.',
                    '07:45 – 09:00 | Morning activity / island visit.',
                    '09:30 | Enjoy brunch in the restaurant.',
                    '11:00 | Arrive at the pier and wait for return transportation.',
                    '15:00 – 15:30 | Drop-off at your hotel in Hanoi Old Quarters.',
                ],
            ],
        ];
    }

    /**
     * @return list<array{title: string, items: list<string>}>
     */
    private function defaultItinerary3d2n(string $bay): array
    {
        return [
            [
                'title' => 'DAY 1: HANOI - '.strtoupper($bay),
                'items' => [
                    '07:45 | Pickup from Hanoi Old Quarters.',
                    '12:00 | Boarding and lunch onboard.',
                    '15:00 | Afternoon activities in quiet lagoons.',
                    '19:30 | Dinner and overnight on board.',
                ],
            ],
            [
                'title' => 'DAY 2: DISCOVER THE BAY',
                'items' => [
                    '06:30 | Tai Chi on the sundeck followed by light breakfast.',
                    '08:00 | Kayaking or bamboo boat through quiet lagoons.',
                    '11:30 | Return to the cruise for lunch and free time.',
                    '15:00 | Swim / beach time or optional spa services.',
                    '19:00 | Sunset dinner and evening entertainment.',
                ],
            ],
            [
                'title' => 'DAY 3: RETURN TO HANOI',
                'items' => [
                    '06:00 | Early breakfast and check-out from cabins.',
                    '10:30 | Disembark and transfer back to Hanoi.',
                    '14:30 – 15:30 | Drop-off at your hotel in Hanoi Old Quarters.',
                ],
            ],
        ];
    }

    /**
     * @return list<array{id: string, name: string, pax: int, size: string, feature: string, price: int}>
     */
    private function defaultRooms(int $base): array
    {
        return [
            [
                'id' => 'single',
                'name' => 'Single Room',
                'pax' => 1,
                'size' => '15 m2',
                'feature' => 'Balcony',
                'price' => (int) round($base * 1.5),
            ],
            [
                'id' => 'deluxe-twin',
                'name' => 'Deluxe Twin',
                'pax' => 2,
                'size' => '15 m2',
                'feature' => 'Balcony',
                'price' => $base,
            ],
            [
                'id' => 'deluxe-double',
                'name' => 'Deluxe Double',
                'pax' => 2,
                'size' => '15 m2',
                'feature' => 'Balcony',
                'price' => $base,
            ],
            [
                'id' => 'family-triple',
                'name' => 'Family Triple',
                'pax' => 3,
                'size' => '22 m2',
                'feature' => 'Balcony',
                'price' => (int) round($base * 0.95),
            ],
            [
                'id' => 'family-quad',
                'name' => 'Family Suite',
                'pax' => 4,
                'size' => '28 m2',
                'feature' => 'Balcony',
                'price' => (int) round($base * 0.9),
            ],
        ];
    }

    /**
     * @return list<array{q: string, a: string}>
     */
    private function defaultFaqs(): array
    {
        return [
            [
                'q' => 'What should I bring for the cruise?',
                'a' => 'Bring light clothing, sunscreen, a swimsuit, comfortable shoes, insect repellent, and any personal medication. Formal wear is not required.',
            ],
            [
                'q' => 'How does the pickup and drop-off work?',
                'a' => 'We offer complimentary hotel pickup and drop-off in Hanoi Old Quarter. Pickup from Ninh Binh or Ha Long City is available upon request.',
            ],
            [
                'q' => 'Do they cater to special dietary requirements?',
                'a' => 'Yes. Please inform us in advance about vegetarian, vegan, gluten-free, or other dietary needs so the cruise kitchen can prepare accordingly.',
            ],
            [
                'q' => 'What is the cancellation and refund policy?',
                'a' => 'Free cancellation is available up to 7 days before departure. Cancellations within 7 days may incur fees depending on the cruise policy.',
            ],
            [
                'q' => 'What is the child policy?',
                'a' => 'Children under 5 are usually free when sharing with parents (no extra bed). Ages 5–11 receive discounted rates. Please confirm when booking.',
            ],
            [
                'q' => 'Is travel insurance included?',
                'a' => 'Basic onboard insurance is included. We recommend purchasing personal travel insurance for medical and trip cancellation coverage.',
            ],
        ];
    }
}
