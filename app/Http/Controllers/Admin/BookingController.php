<?php

namespace App\Http\Controllers\Admin;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\RestaurantTable;
use App\Services\TableAvailabilityService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'date' => $request->date('date')?->toDateString() ?? now()->toDateString(),
            'status' => $request->string('status')->toString() ?: null,
        ];

        $bookings = Booking::query()
            ->with(['user', 'table'])
            ->forDate($filters['date'])
            ->when($filters['status'], fn ($query) => $query->where('status', $filters['status']))
            ->orderBy('start_time')
            ->get();

        return view('admin.bookings.index', [
            'bookings' => $bookings,
            'filters' => $filters,
            'tables' => RestaurantTable::query()->orderBy('number')->get(),
            'statuses' => BookingStatus::labels(),
        ]);
    }

    public function updateStatus(Request $request, Booking $booking): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::enum(BookingStatus::class)],
        ], [
            'status.required' => 'Укажите статус брони.',
        ], [
            'status' => 'статус',
        ]);

        $status = BookingStatus::from($data['status']);

        if ($status->isBlocking()
            && ! TableAvailabilityService::fromConfig()->isTableFree(
                $booking->table,
                Carbon::parse($booking->booking_date),
                Carbon::parse($booking->start_time)->format('H:i'),
                $booking->id,
            )) {
            return back()->with('error', "Столик №{$booking->table->number} уже занят другим бронированием на это время.");
        }

        $booking->update(['status' => $status]);

        return back()->with('status', "Статус брони №{$booking->id} изменён на «{$status->label()}».");
    }

    public function destroy(Booking $booking): RedirectResponse
    {
        $booking->delete();

        return back()->with('status', 'Бронь удалена.');
    }
}
