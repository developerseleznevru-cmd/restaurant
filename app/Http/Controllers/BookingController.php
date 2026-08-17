<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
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
        $bookings = $request->user()->bookings()
            ->with('table')
            ->orderByDesc('booking_date')
            ->orderByDesc('start_time')
            ->get()
            ->groupBy(fn (Booking $booking) => $booking->booking_date >= now()->toDateString() ? 'upcoming' : 'past');

        return view('bookings.index', [
            'upcoming' => $bookings->get('upcoming', collect()),
            'past' => $bookings->get('past', collect()),
        ]);
    }

    public function create(): View
    {
        return view('bookings.create', [
            'times' => $this->allowedTimes(),
            'maxGuests' => (int) config('booking.max_party_size'),
            'maxDaysAhead' => (int) config('booking.max_days_ahead'),
        ]);
    }

    public function selectTable(Request $request): View
    {
        $data = $request->validate([
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'start_time' => ['required', Rule::in($this->allowedTimes())],
            'guests' => ['required', 'integer', 'between:1,'.config('booking.max_party_size')],
        ], [
            'booking_date.after_or_equal' => 'Дата бронирования не может быть в прошлом.',
            'start_time.in' => 'Выбранное время недоступно для бронирования.',
            'guests.between' => 'Количество гостей должно быть от 1 до :max.',
        ], [
            'booking_date' => 'дата',
            'start_time' => 'время',
            'guests' => 'количество гостей',
        ]);

        $date = Carbon::parse($data['booking_date']);

        return view('bookings.select', [
            'date' => $date,
            'time' => $data['start_time'],
            'guests' => (int) $data['guests'],
            'tables' => TableAvailabilityService::fromConfig()->availableTables($date, $data['start_time'], (int) $data['guests']),
        ]);
    }

    public function store(StoreBookingRequest $request): RedirectResponse
    {
        $booking = Booking::query()->create([
            'user_id' => $request->user()->id,
            'table_id' => $request->integer('table_id'),
            'booking_date' => $request->input('booking_date'),
            'start_time' => $request->input('start_time').':00',
            'end_time' => Carbon::parse($request->input('booking_date'))
                ->setTimeFromTimeString($request->input('start_time'))
                ->addMinutes((int) config('booking.duration_minutes'))
                ->format('H:i:s'),
            'guests' => $request->integer('guests'),
            'comment' => $request->input('comment') ?: null,
        ]);

        return redirect()->route('bookings.show', $booking)
            ->with('status', 'Столик успешно забронирован!');
    }

    public function show(Request $request, Booking $booking): View
    {
        $this->ensureCanView($request, $booking);

        return view('bookings.show', ['booking' => $booking->load(['table', 'user'])]);
    }

    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        $this->ensureCanView($request, $booking);

        if (! $booking->canBeCancelledBy($request->user())) {
            return back()->with('error', 'Эту бронь нельзя отменить.');
        }

        $booking->update(['status' => BookingStatus::Cancelled]);

        return back()->with('status', 'Бронь отменена.');
    }

    private function ensureCanView(Request $request, Booking $booking): void
    {
        abort_unless(
            $request->user()->is_admin || $booking->user_id === $request->user()->id,
            403,
        );
    }

    private function allowedTimes(): array
    {
        $opening = Carbon::createFromFormat('H:i', config('booking.opening_time'));
        $last = Carbon::createFromFormat('H:i', config('booking.last_booking_time'));
        $step = (int) config('booking.time_step_minutes');

        $times = [];

        while ($opening->lte($last)) {
            $times[] = $opening->format('H:i');
            $opening->addMinutes($step);
        }

        return $times;
    }
}
