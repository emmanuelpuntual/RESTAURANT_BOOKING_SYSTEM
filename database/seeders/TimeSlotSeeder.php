<?php

namespace Database\Seeders;

use App\Models\TimeSlot;
use Illuminate\Database\Seeder;

class TimeSlotSeeder extends Seeder
{
    public function run(): void
    {
        $times = [
            ['11:00:00', '12:30:00'],
            ['12:30:00', '14:00:00'],
            ['14:00:00', '15:30:00'],
            ['17:00:00', '18:30:00'],
            ['18:30:00', '20:00:00'],
            ['20:00:00', '21:30:00'],
            ['21:30:00', '23:00:00'],
        ];

        foreach ($times as $time) {
            TimeSlot::create([
                'start_time' => $time[0],
                'end_time' => $time[1],
            ]);
        }
    }
}