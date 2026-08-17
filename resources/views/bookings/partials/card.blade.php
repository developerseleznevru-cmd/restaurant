<div class="bg-royal-900 border border-royal-700 overflow-hidden shadow-sm sm:rounded-lg">
    <div class="p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <span class="text-lg font-semibold text-white">Стол №{{ $booking->table->number }}</span>
                <x-booking-status-badge :status="$booking->status" />
            </div>
            <p class="mt-1 text-sm text-gray-300">{{ $booking->table->location }}</p>
            <p class="mt-2 text-gray-100">
                {{ \Carbon\Carbon::parse($booking->booking_date)->translatedFormat('j F Y') }},
                {{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }}–{{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }},
                гостей: {{ $booking->guests }}
            </p>
            @if ($booking->comment)
                <p class="mt-2 text-sm text-gray-400">«{{ $booking->comment }}»</p>
            @endif
        </div>

        <div class="flex items-center gap-3 shrink-0">
            <a href="{{ route('bookings.show', $booking) }}" class="text-sm text-gold-400 hover:text-gold-300 underline">
                Подробнее
            </a>
            @if ($booking->canBeCancelledBy(auth()->user()))
                <form method="POST" action="{{ route('bookings.cancel', $booking) }}"
                    onsubmit="return confirm('Отменить эту бронь?');">
                    @csrf
                    @method('DELETE')
                    <x-secondary-button type="submit" class="text-red-600 hover:text-red-700">
                        Отменить
                    </x-secondary-button>
                </form>
            @endif
        </div>
    </div>
</div>
