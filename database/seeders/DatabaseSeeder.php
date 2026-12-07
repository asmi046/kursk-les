<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            SeoDataSeeder::class,
            MenuSeeder::class,
            ContactSeeder::class,
            AdvantagesBlockSeeder::class,
            IndividualBlockSeeder::class,
            ReasonsBlockSeeder::class,
            CertificateSeeder::class,
            AboutBlockSeeder::class,
            ProjectSeeder::class,
            PageSeeder::class,
            RestaurantOfferSeeder::class,
            // ProductSeeder::class,
            RealProductSeeder::class,
            CategorySeeder::class,
            CategoryProductSeeder::class,
            AdminUserSeeder::class,
        ]);
    }
}
