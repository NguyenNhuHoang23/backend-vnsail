<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'title' => 'Best Halong Bay cruise day tour – Review Top 10 (Update 2025)',
                'slug' => 'best-halong-bay-cruise-day-tour-review-top-10-update-2025',
                'category' => 'Cruises news',
                'excerpt' => 'Compare the top day cruises in Ha Long Bay for scenery, food, activities, and value in 2025.',
                'content' => <<<'HTML'
<h2>Overview</h2>
<p>Looking for the <strong>best day cruise</strong> in Ha Long Bay? This guide compares routes, food, and activities so you can book with confidence.</p>
<h3>What to expect</h3>
<ul>
<li>Scenic limestone landscapes</li>
<li>Kayaking or bamboo boat options</li>
<li>Fresh seafood lunch onboard</li>
</ul>
<h3>Quick tips</h3>
<ol>
<li>Book early for weekend departures</li>
<li>Bring sunscreen and a light jacket</li>
<li>Ask about hotel pickup in Old Quarter</li>
</ol>
<p><s>Avoid peak midday heat if possible</s> Prefer morning departures for clearer views.</p>
<p><img src="https://images.unsplash.com/photo-1528127269322-539801943592?w=1200" alt="Ha Long Bay cruise" class="news-img"></p>
HTML,
            ],
            [
                'title' => 'Is Lan Ha Bay luxury cruise worth staying?',
                'slug' => 'is-lan-ha-bay-luxury-cruise-worth-staying',
                'category' => 'Cruises news',
                'excerpt' => 'A practical guide to choosing luxury Lan Ha Bay overnight cruises that match your budget.',
                'content' => <<<'HTML'
<h2>Is a luxury overnight cruise worth it?</h2>
<p>For couples and families who want <strong>more space</strong> and quieter waters, Lan Ha Bay is often the better pick.</p>
<h3>Pros</h3>
<ul>
<li>Quieter lagoons than central Ha Long</li>
<li>Modern suites with balcony</li>
<li>Better sunset views on many routes</li>
</ul>
<h3>Cons</h3>
<ul>
<li>Higher price than day tours</li>
<li>Transfer time from Hanoi</li>
</ul>
<p><strong>Bottom line:</strong> If you value comfort and scenery, a 2D1N luxury cruise is worth it.</p>
HTML,
            ],
            [
                'title' => 'Best Food in Halong Bay – Top 20 Must-Try',
                'slug' => 'best-food-in-halong-bay-top-20-must-try',
                'category' => 'Life Style',
                'excerpt' => 'From fresh seafood to cruise-set menus, discover must-try dishes around Ha Long Bay.',
                'content' => <<<'HTML'
<h2>Must-try dishes</h2>
<ul>
<li>Grilled seafood platter</li>
<li>Squid stir-fried with pineapple</li>
<li>Fresh spring rolls</li>
<li>Vietnamese coffee on sundeck</li>
</ul>
<blockquote><p>Tip: Tell the cruise team about dietary needs before boarding.</p></blockquote>
HTML,
            ],
        ];

        foreach ($items as $index => $item) {
            News::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'title' => $item['title'],
                    'category' => $item['category'],
                    'excerpt' => $item['excerpt'],
                    'cover_image' => null,
                    'content' => $item['content'],
                    'is_published' => true,
                    'published_at' => now()->subDays($index),
                    'sort_order' => $index + 1,
                ],
            );
        }
    }
}
