<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-100 leading-tight">
            Бронь №{{ $booking->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 rounded-md bg-royal-800 border border-gold-500/40 p-4 text-sm text-gold-300">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-royal-900 border border-royal-700 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center gap-3">
                        <h3 class="text-xl font-bold text-white">Стол №{{ $booking->table->number }}</h3>
                        <x-booking-status-badge :status="$booking->status" />
                    </div>
                    <p class="mt-1 text-sm text-gray-300">{{ $booking->table->location }}</p>

                    <dl class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-sm">
                        <div>
                            <dt class="text-gray-400">Дата</dt>
                            <dd class="mt-1 font-medium text-white">{{ \Carbon\Carbon::parse($booking->booking_date)->translatedFormat('j F Y') }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-400">Время</dt>
                            <dd class="mt-1 font-medium text-white">{{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }}–{{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-400">Гостей</dt>
                            <dd class="mt-1 font-medium text-white">{{ $booking->guests }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-400">Имя гостя</dt>
                            <dd class="mt-1 font-medium text-white">{{ $booking->user->name }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-gray-400">Комментарий</dt>
                            <dd class="mt-1 font-medium text-white">{{ $booking->comment ?: '—' }}</dd>
                        </div>
                    </dl>

                    <div class="mt-8 flex items-center gap-4">
                        <a href="{{ route('bookings.index') }}" class="text-sm text-gold-400 hover:text-gold-300 underline">
                            К списку броней
                        </a>
                        @if ($booking->canBeCancelledBy(auth()->user()))
                            <form method="POST" action="{{ route('bookings.cancel', $booking) }}"
                                onsubmit="return confirm('Отменить эту бронь?');">
                                @csrf
                                @method('DELETE')
                                <x-danger-button type="submit">
                                    Отменить бронь
                                </x-danger-button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
