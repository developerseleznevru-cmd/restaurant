<?php

namespace Database\Factories;

use App\Models\RestaurantTable;
use Illuminate\Database\Eloquent\Factories\Factory;

class RestaurantTableFactory extends Factory
{
    protected $model = RestaurantTable::class;

    public function definition(): array
    {
        return [
            'number' => fake()->unique()->numberBetween(1, 200),
            'seats' => fake()->randomElement([2, 4, 6, 8, 10]),
            'location' => fake()->randomElement(['Основной зал', 'Терраса', 'VIP-кабинет']),
            'is_active' => true,
        ];
    }
}
