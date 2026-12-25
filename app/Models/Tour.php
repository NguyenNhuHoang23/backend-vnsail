<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Tour extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'bay',
        'pickup',
        'price',
        'seed',
        'prompt',
        'duration',
        'sea_route',
        'category',
        'rating',
        'cabins',
        'available_seats',
        'reviews',
        'overview',
        'cover_image',
        'gallery_images',
        'map_image',
        'amenities',
        'types',
        'activities',
        'highlights',
        'included',
        'excluded',
        'facilities',
        'itinerary_2d1n',
        'itinerary_3d2n',
        'rooms',
        'faqs',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'seed' => 'integer',
            'rating' => 'integer',
            'cabins' => 'integer',
            'available_seats' => 'integer',
            'reviews' => 'integer',
            'gallery_images' => 'array',
            'amenities' => 'array',
            'types' => 'array',
            'activities' => 'array',
            'highlights' => 'array',
            'included' => 'array',
            'excluded' => 'array',
            'facilities' => 'array',
            'itinerary_2d1n' => 'array',
            'itinerary_3d2n' => 'array',
            'rooms' => 'array',
            'faqs' => 'array',
            'is_published' => 'boolean',
        ];
    }

    public function isOpen(): bool
    {
        return $this->is_published && (int) $this->available_seats > 0;
    }

    /**
     * @return array<string, mixed>
     */
    public function toPublicArray(): array
    {
        $payload = $this->toArray();

        if ($this->duration === 'Day tour') {
            $payload['itinerary_2d1n'] = self::normalizeDayTourItinerary(
                is_array($this->itinerary_2d1n) ? $this->itinerary_2d1n : [],
                (string) $this->bay,
            );
            $payload['itinerary_3d2n'] = [];
        }

        return $payload;
    }

    /**
     * @param  list<array{title?: string, items?: list<string>}>  $days
     * @return list<array{title: string, items: list<string>}>
     */
    public static function normalizeDayTourItinerary(array $days, string $bay): array
    {
        $overnight = count($days) > 1;
        foreach ($days as $day) {
            if (preg_match('/DAY\s*[2-9]/i', (string) ($day['title'] ?? ''))) {
                $overnight = true;
                break;
            }
        }

        if (! $overnight && count($days) === 1) {
            return [[
                'title' => (string) ($days[0]['title'] ?? 'DAY TOUR'),
                'items' => array_values(array_filter(array_map('strval', $days[0]['items'] ?? []))),
            ]];
        }

        return self::defaultDayTourItinerary($bay);
    }

    /**
     * @return list<array{title: string, items: list<string>}>
     */
    public static function defaultDayTourItinerary(string $bay): array
    {
        $place = trim($bay) !== '' ? $bay : 'the bay';

        return [[
            'title' => 'DAY TOUR: HANOI - '.strtoupper($place),
            'items' => [
                '07:45-08:30 | Our bus will pick you up from your hotel in Hanoi Old Quarters.',
                '11:45 – 12:00 | Boarding – enjoy welcome drink, cruise briefing and safety instructions.',
                '12:30 – 13:30 | Lunch while cruising towards the bay.',
                '13:30 – 15:30 | Cruise through quiet scenic areas of '.$place.'.',
                '15:30 | Visit a renowned cave, or join kayaking / swimming if weather permits.',
                '16:30 | Return to the pier and wait for transfer back.',
                '20:00 – 20:30 | Drop-off at your hotel in Hanoi Old Quarters.',
            ],
        ]];
    }

    public function seatsNeededForBooking(int $adults, int $children = 0): int
    {
        return max(0, $adults) + max(0, $children);
    }

    /**
     * Decrement remaining seats for a booking. Closes the tour when seats hit 0.
     */
    public function consumeSeats(int $seats): void
    {
        $seats = max(0, $seats);
        $remaining = max(0, (int) $this->available_seats - $seats);

        $this->available_seats = $remaining;
        if ($remaining <= 0) {
            $this->is_published = false;
            $this->available_seats = 0;
        }
        $this->save();
    }

    public static function makeSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $i = 2;

        while (
            static::query()
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }
}
