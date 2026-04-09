<?php

namespace Database\Seeders;

use App\Models\ReservationStatus;
use Illuminate\Database\Seeder;

class ReservationStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = ['pending', 'confirmed', 'cancelled', 'completed'];
        foreach ($statuses as $status) {
            ReservationStatus::create(['status_name' => $status]);
        }
    }
}