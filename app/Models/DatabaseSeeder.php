<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            DonorSeeder::class,
            CampSeeder::class,
            DonationSeeder::class,
            BloodRequestSeeder::class,
            SmartFeaturesSeeder::class,
        ]);
    }
}
