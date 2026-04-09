<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ReservationStatusSeeder::class,
            TimeSlotSeeder::class,
            RestaurantTableSeeder::class,
            PaymentMethodSeeder::class,
            PaymentStatusSeeder::class,
        ]);
    }
}