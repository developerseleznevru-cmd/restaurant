<?php

namespace Database\Factories;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\RestaurantTable;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookingFactory extends Factory
{
    protected $model = Booking::class;

    public function definition(): array
    {
        $start = fake()->randomElement(['12:00', '13:00', '14:00', '15:00', '16:00', '17:00', '18:00', '19:00', '20:00', '21:00']);

        return [
            'user_id' => User::factory(),
            'table_id' => RestaurantTable::factory(),
            'booking_date' => fake()->dateTimeBetween('today', '+14 days')->format('Y-m-d'),
            'start_time' => $start.':00',
            'end_time' => date('H:i:s', strtotime($start) + config('booking.duration_minutes') * 60),
            'guests' => 2,
            'status' => BookingStatus::New->value,
            'comment' => fake()->optional(0.3)->sentence(4),
        ];
    }
}
