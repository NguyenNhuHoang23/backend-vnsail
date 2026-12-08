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
        'payment_methods',
    ];

    protected function casts(): array
    {
        return [
            'offices' => 'array',
            'payment_methods' => 'array',
        ];
    }

    /**
     * @return list<array{name: string, image_url: string|null}>
     */
    public static function defaultPaymentMethods(): array
    {
        return [
            ['name' => 'PayPal', 'image_url' => null],
            ['name' => 'Mastercard', 'image_url' => null],
            ['name' => 'Visa', 'image_url' => null],
            ['name' => 'Amex', 'image_url' => null],
            ['name' => 'Discover', 'image_url' => null],
            ['name' => 'JCB', 'image_url' => null],
            ['name' => 'UnionPay', 'image_url' => null],
            ['name' => 'G Pay', 'image_url' => null],
            ['name' => 'Apple Pay', 'image_url' => null],
            ['name' => 'Klarna', 'image_url' => null],
        ];
    }

    public static function current(): self
    {
        $setting = static::query()->first();
        if ($setting) {
            if (! is_array($setting->payment_methods) || $setting->payment_methods === []) {
                $setting->payment_methods = static::defaultPaymentMethods();
                $setting->save();
            }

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
            'payment_methods' => static::defaultPaymentMethods(),
        ]);
    }
}
