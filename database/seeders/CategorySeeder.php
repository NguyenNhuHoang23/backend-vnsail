<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'title' => 'Family',
                'slug' => 'family',
                'description' => 'Family-friendly cruises with spacious cabins, kids activities, and flexible schedules for all ages.',
                'sort_order' => 1,
            ],
            [
                'title' => 'Friends',
                'slug' => 'friends',
                'description' => 'Fun group cruises designed for friends who want shared adventures, kayaking, and social dining.',
                'sort_order' => 2,
            ],
            [
                'title' => 'Honey couple',
                'slug' => 'honey-couple',
                'description' => 'Romantic cruise experiences for couples, with sunset views, private dining, and cozy suites.',
                'sort_order' => 3,
            ],
            [
                'title' => 'Party cruise',
                'slug' => 'party-cruise',
                'description' => 'Lively party cruises with music, sundeck gatherings, and entertainment for memorable nights.',
                'sort_order' => 4,
            ],
            [
                'title' => 'Private cruise',
                'slug' => 'private-cruise',
                'description' => 'Exclusive private cruises with personalized itineraries, dedicated crew, and full privacy.',
                'sort_order' => 5,
            ],
        ];

        foreach ($items as $item) {
            Category::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'title' => $item['title'],
                    'description' => $item['description'],
                    'image' => null,
                    'sort_order' => $item['sort_order'],
                    'is_active' => true,
                ],
            );
        }
    }
}
