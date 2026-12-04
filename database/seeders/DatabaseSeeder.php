<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CurrencySeeder::class, 
            FacilitySeeder::class, 
            UserSeeder::class,
            DemoVehicleSeeder::class,
            CitySeeder::class,
            FaqSeeder::class,
            PageSeeder::class,
            AdminStaffSeeder::class,
            CityLinkSeeder::class,
        ]);
    }
}