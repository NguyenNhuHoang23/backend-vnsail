<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactSetting extends Model
{
    protected $fillable = [
        'phone',
        'whatsapp',
        'zalo',
        'email',
        'facebook_url',
        'instagram_url',
        'tiktok_url',
        'offices',
    ];

    protected function casts(): array
    {
        return [
            'offices' => 'array',
        ];
    }

    public static function current(): self
    {
        $setting = static::query()->first();
        if ($setting) {
            return $setting;
        }

        return static::query()->create([
            'phone' => '+84 92 678 2368',
            'whatsapp' => '84926782368',
            'zalo' => '84926782368',
            'email' => 'hello@vnsail.tours',
            'facebook_url' => 'https://facebook.com',
            'instagram_url' => 'https://instagram.com',
            'tiktok_url' => 'https://tiktok.com',
            'offices' => [
                [
                    'city' => 'Ha Noi',
                    'addresses' => [
                        [
                            'line' => '5 Au Trieu street, Hoan Kiem District, Ha Noi, Viet Nam',
                            'phone' => '+84 92 678 2368',
                        ],
                        [
                            'line' => '22 Tho Xuong Street, Hoan Kiem District, Hanoi, Vietnam',
                            'phone' => '+84 92 678 2368',
                        ],
                    ],
                ],
                [
                    'city' => 'Halong City',
                    'addresses' => [
                        [
                            'line' => 'Tuan Chau Marina, Ha Long City, Quang Ninh, Viet Nam',
                            'phone' => '+84 92 678 2368',
                        ],
                    ],
                ],
            ],
        ]);
    }
}
