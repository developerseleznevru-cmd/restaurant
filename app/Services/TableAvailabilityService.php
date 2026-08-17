<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Models\RestaurantTable;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

class TableAvailabilityService
{
    public function __construct(
        private readonly int $durationMinutes,
    ) {}

    public static function fromConfig(): self
    {
        return new self((int) config('booking.duration_minutes'));
    }

    public function availableTables(CarbonInterface $date, string $time, int $guests): Collection
    {
        $start = $date->copy()->setTimeFromTimeString($time);
        $end = $start->copy()->addMinutes($this->durationMinutes);

        return RestaurantTable::query()
            ->where('is_active', true)
            ->where('seats', '>=', $guests)
            ->whereDoesntHave('bookings', function ($query) use ($date, $start, $end) {
                $query->where('booking_date', $date->toDateString())
                    ->whereIn('status', BookingStatus::blocking())
                    ->where('start_time', '<', $end->format('H:i:s'))
                    ->where('end_time', '>', $start->format('H:i:s'));
            })
            ->orderBy('number')
            ->get();
    }

    public function isTableFree(RestaurantTable $table, CarbonInterface $date, string $time, ?int $ignoreBookingId = null): bool
    {
        $start = $date->copy()->setTimeFromTimeString($time);
        $end = $start->copy()->addMinutes($this->durationMinutes);

        $conflict = $table->bookings()
            ->where('booking_date', $date->toDateString())
            ->whereIn('status', BookingStatus::blocking())
            ->where('start_time', '<', $end->format('H:i:s'))
            ->where('end_time', '>', $start->format('H:i:s'))
            ->when($ignoreBookingId, fn ($query) => $query->whereKeyNot($ignoreBookingId))
            ->exists();

        return ! $conflict;
    }
}
