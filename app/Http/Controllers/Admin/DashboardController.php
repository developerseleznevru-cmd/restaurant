<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\RestaurantTable;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = now()->toDateString();

        $todayBookings = Booking::query()
            ->with(['user', 'table'])
            ->forDate($today)
            ->orderBy('start_time')
            ->get();

        $activeToday = $todayBookings->filter(fn (Booking $booking) => in_array($booking->status, BookingStatus::blocking(), true));

        $upcoming = Booking::query()
            ->active()
            ->whereBetween('booking_date', [now()->addDay()->toDateString(), now()->addDays(7)->toDateString()])
            ->get()
            ->groupBy('booking_date');

        return view('admin.dashboard', [
            'today' => $today,
            'todayBookings' => $todayBookings,
            'countToday' => $activeToday->count(),
            'guestsToday' => $activeToday->sum('guests'),
            'countNew' => $todayBookings->where('status', BookingStatus::New)->count(),
            'countConfirmed' => $todayBookings->where('status', BookingStatus::Confirmed)->count(),
            'countCancelled' => $todayBookings->where('status', BookingStatus::Cancelled)->count(),
            'countCompleted' => $todayBookings->where('status', BookingStatus::Completed)->count(),
            'countNoShow' => $todayBookings->where('status', BookingStatus::NoShow)->count(),
            'week' => collect(range(1, 7))
                ->mapWithKeys(fn (int $day) => [
                    now()->addDays($day)->toDateString() => $upcoming->get(now()->addDays($day)->toDateString(), collect())->count(),
                ]),
            'tables' => RestaurantTable::query()->where('is_active', true)->orderBy('number')->get(),
        ]);
    }
}
