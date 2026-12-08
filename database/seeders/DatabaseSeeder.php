<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            TourSeeder::class,
            CategorySeeder::class,
            NewsSeeder::class,
            DestinationSeeder::class,
            ContactSettingSeeder::class,
            HomeSettingSeeder::class,
            AboutSettingSeeder::class,


        ]);
    }
}
