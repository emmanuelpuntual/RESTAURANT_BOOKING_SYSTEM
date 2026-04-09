<?php

namespace Database\Seeders;

use App\Models\RestaurantTable;
use Illuminate\Database\Seeder;

class RestaurantTableSeeder extends Seeder
{
    public function run(): void
    {
        $tables = [
            ['table_number' => 1, 'capacity' => 2, 'location' => 'Window'],
            ['table_number' => 2, 'capacity' => 2, 'location' => 'Window'],
            ['table_number' => 3, 'capacity' => 4, 'location' => 'Main Floor'],
            ['table_number' => 4, 'capacity' => 4, 'location' => 'Main Floor'],
            ['table_number' => 5, 'capacity' => 4, 'location' => 'Main Floor'],
            ['table_number' => 6, 'capacity' => 6, 'location' => 'Private Room'],
            ['table_number' => 7, 'capacity' => 6, 'location' => 'Private Room'],
            ['table_number' => 8, 'capacity' => 8, 'location' => 'VIP Room'],
        ];

        foreach ($tables as $table) {
            RestaurantTable::create($table);
        }
    }
}