<?php

namespace Database\Seeders;

use App\Models\RestaurantTable;
use Illuminate\Database\Seeder;

class RestaurantTableSeeder extends Seeder
{
    public function run(): void
    {
        $tables = [
            ['number' => 1, 'seats' => 2, 'location' => 'Основной зал'],
            ['number' => 2, 'seats' => 2, 'location' => 'Основной зал'],
            ['number' => 3, 'seats' => 4, 'location' => 'Основной зал'],
            ['number' => 4, 'seats' => 4, 'location' => 'Основной зал'],
            ['number' => 5, 'seats' => 6, 'location' => 'Основной зал'],
            ['number' => 6, 'seats' => 2, 'location' => 'Терраса'],
            ['number' => 7, 'seats' => 2, 'location' => 'Терраса'],
            ['number' => 8, 'seats' => 4, 'location' => 'Терраса'],
            ['number' => 9, 'seats' => 4, 'location' => 'Терраса'],
            ['number' => 10, 'seats' => 8, 'location' => 'VIP-кабинет'],
            ['number' => 11, 'seats' => 10, 'location' => 'VIP-кабинет'],
            ['number' => 12, 'seats' => 6, 'location' => 'VIP-кабинет'],
        ];

        foreach ($tables as $table) {
            RestaurantTable::query()->updateOrCreate(
                ['number' => $table['number']],
                $table,
            );
        }
    }
}
