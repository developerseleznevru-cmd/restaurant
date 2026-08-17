<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-100 leading-tight">
            Брони гостей
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 rounded-md bg-royal-800 border border-gold-500/40 p-4 text-sm text-gold-300">
                    {{ session('status') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 rounded-md bg-royal-800 border border-red-500/40 p-4 text-sm text-red-300">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-royal-900 border border-royal-700 overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-4">
                    <form method="GET" action="{{ route('admin.bookings.index') }}" class="flex flex-wrap items-end gap-4">
                        <div>
                            <x-input-label for="date" :value="__('Дата')" />
                            <x-text-input id="date" class="block mt-1" type="date" name="date" :value="$filters['date']" />
                        </div>
                        <div>
                            <x-input-label for="status" :value="__('Статус')" />
                            <select id="status" name="status"
                                class="block mt-1 rounded-md border-royal-600 bg-royal-950 text-gray-100 shadow-sm focus:border-gold-500 focus:ring-gold-500">
                                <option value="">Все</option>
                                @foreach ($statuses as $value => $label)
                                    <option value="{{ $value }}" @selected($filters['status'] === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex gap-2">
                            <x-primary-button >Показать</x-primary-button>
                            <a href="{{ route('admin.bookings.index') }}" class="inline-flex items-center px-4 py-2 bg-royal-900 border border-royal-600 rounded-md font-semibold text-xs text-gray-200 uppercase tracking-widest hover:bg-royal-900">
                                Сброс
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="bg-royal-900 border border-royal-700 overflow-hidden shadow-sm sm:rounded-lg">
                @if ($bookings->isEmpty())
                    <p class="p-12 text-center text-gray-400">Броней по заданным условиям не найдено.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-sm">
                            <thead>
                                <tr class="text-left text-gray-400 border-b">
                                    <th class="px-6 py-3">Время</th>
                                    <th class="px-6 py-3">Стол</th>
                                    <th class="px-6 py-3">Гость</th>
                                    <th class="px-6 py-3">Гостей</th>
                                    <th class="px-6 py-3">Комментарий</th>
                                    <th class="px-6 py-3">Статус</th>
                                    <th class="px-6 py-3"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-royal-800">
                                @foreach ($bookings as $booking)
                                    <tr>
                                        <td class="px-6 py-3 whitespace-nowrap">{{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }}–{{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}</td>
                                        <td class="px-6 py-3">№{{ $booking->table->number }} <span class="text-gray-400">({{ $booking->table->location }})</span></td>
                                        <td class="px-6 py-3">
                                            <div class="flex items-center gap-3">
                                                <x-avatar :user="$booking->user" class="h-8 w-8" />
                                                <div>
                                                    <span class="font-medium text-white">{{ $booking->user->name }}</span>
                                                    <span class="block text-xs text-gray-400">{{ $booking->user->phone }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-3">{{ $booking->guests }}</td>
                                        <td class="px-6 py-3 text-gray-400 max-w-xs truncate">{{ $booking->comment ?: '—' }}</td>
                                        <td class="px-6 py-3"><x-booking-status-badge :status="$booking->status" /></td>
                                        <td class="px-6 py-3">
                                            <div class="flex items-center gap-2 justify-end">
                                                @if ($booking->status === \App\Enums\BookingStatus::New)
                                                    <form method="POST" action="{{ route('admin.bookings.status', $booking) }}">
                                                        @csrf
                                                        <input type="hidden" name="status" value="{{ \App\Enums\BookingStatus::Confirmed->value }}">
                                                        <button type="submit"
                                                            class="inline-flex items-center px-3 py-1.5 bg-gold-500 text-royal-950 rounded-md font-semibold text-xs uppercase tracking-wider hover:bg-gold-400">
                                                            Одобрить
                                                        </button>
                                                    </form>
                                                    <form method="POST" action="{{ route('admin.bookings.status', $booking) }}"
                                                        onsubmit="return confirm('Отклонить бронь №{{ $booking->id }}?');">
                                                        @csrf
                                                        <input type="hidden" name="status" value="{{ \App\Enums\BookingStatus::Cancelled->value }}">
                                                        <button type="submit"
                                                            class="inline-flex items-center px-3 py-1.5 border border-red-500/60 text-red-300 rounded-md font-semibold text-xs uppercase tracking-wider hover:bg-red-500/10">
                                                            Отклонить
                                                        </button>
                                                    </form>
                                                @else
                                                    @foreach (\App\Enums\BookingStatus::cases() as $status)
                                                        @if ($status !== $booking->status)
                                                            <form method="POST" action="{{ route('admin.bookings.status', $booking) }}">
                                                                @csrf
                                                                <input type="hidden" name="status" value="{{ $status->value }}">
                                                                <button type="submit" class="text-xs text-gray-400 hover:text-gold-400 underline"
                                                                    title="Изменить статус на «{{ $status->label() }}»">
                                                                    {{ $status->label() }}
                                                                </button>
                                                            </form>
                                                        @endif
                                                    @endforeach
                                                @endif

                                                <form method="POST" action="{{ route('admin.bookings.destroy', $booking) }}"
                                                    onsubmit="return confirm('Удалить бронь №{{ $booking->id }}?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-xs text-red-500 hover:text-red-700 underline">Удалить</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
