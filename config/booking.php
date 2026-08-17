<?php

return [
    'duration_minutes' => env('BOOKING_DURATION_MINUTES', 120),
    'opening_time' => env('BOOKING_OPENING_TIME', '12:00'),
    'last_booking_time' => env('BOOKING_LAST_TIME', '21:00'),
    'time_step_minutes' => 30,
    'max_party_size' => 12,
    'max_days_ahead' => 60,
];
