<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-100 leading-tight">
            Панель управления
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
                <div class="bg-royal-900 border border-royal-700 rounded-lg shadow-sm p-5">
                    <p class="text-sm text-gray-400">Броней сегодня</p>
                    <p class="mt-1 text-2xl font-bold text-white">{{ $countToday }}</p>
                </div>
                <div class="bg-royal-900 border border-royal-700 rounded-lg shadow-sm p-5">
                    <p class="text-sm text-gray-400">Гостей сегодня</p>
                    <p class="mt-1 text-2xl font-bold text-white">{{ $guestsToday }}</p>
                </div>
                <div class="bg-royal-900 border border-royal-700 rounded-lg shadow-sm p-5">
                    <p class="text-sm text-gray-400">Новых</p>
                    <p class="mt-1 text-2xl font-bold text-blue-600">{{ $countNew }}</p>
                </div>
                <div class="bg-royal-900 border border-royal-700 rounded-lg shadow-sm p-5">
                    <p class="text-sm text-gray-400">Подтверждено</p>
                    <p class="mt-1 text-2xl font-bold text-green-600">{{ $countConfirmed }}</p>
                </div>
                <div class="bg-royal-900 border border-royal-700 rounded-lg shadow-sm p-5">
                    <p class="text-sm text-gray-400">Отменено</p>
                    <p class="mt-1 text-2xl font-bold text-red-600">{{ $countCancelled }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 bg-royal-900 border border-royal-700 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-semibold text-white">Брони на сегодня — {{ \Carbon\Carbon::parse($today)->translatedFormat('j F Y') }}</h3>
                            <a href="{{ route('admin.bookings.index') }}" class="text-sm text-gold-400 hover:text-gold-300 underline">Все брони</a>
                        </div>

                        @if ($todayBookings->isEmpty())
                            <p class="text-sm text-gray-400 py-8 text-center">На сегодня броней нет.</p>
                        @else
                            <div class="overflow-x-auto">
                                <table class="min-w-full text-sm">
                                    <thead>
                                        <tr class="text-left text-gray-400 border-b">
                                            <th class="py-2 pr-4">Время</th>
                                            <th class="py-2 pr-4">Стол</th>
                                            <th class="py-2 pr-4">Гость</th>
                                            <th class="py-2 pr-4">Гостей</th>
                                            <th class="py-2">Статус</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-royal-800">
                                        @foreach ($todayBookings as $booking)
                                            <tr>
                                                <td class="py-3 pr-4 whitespace-nowrap">{{ \Carbon\Carbon::parse($booking->start_time)->format('H:i') }}–{{ \Carbon\Carbon::parse($booking->end_time)->format('H:i') }}</td>
                                                <td class="py-3 pr-4">№{{ $booking->table->number }}</td>
                                                <td class="py-3 pr-4">
                                                    <div class="flex items-center gap-3">
                                                        <x-avatar :user="$booking->user" class="h-8 w-8" />
                                                        <div>
                                                            <span class="font-medium text-white">{{ $booking->user->name }}</span>
                                                            <span class="block text-xs text-gray-400">{{ $booking->user->phone }}</span>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="py-3 pr-4">{{ $booking->guests }}</td>
                                                <td class="py-3"><x-booking-status-badge :status="$booking->status" /></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="bg-royal-900 border border-royal-700 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="font-semibold text-white mb-4">Брони на 7 дней</h3>
                            <ul class="space-y-2 text-sm">
                                @foreach ($week as $date => $count)
                                    <li class="flex justify-between">
                                        <span>{{ \Carbon\Carbon::parse($date)->translatedFormat('j F') }}</span>
                                        <span class="font-medium">{{ $count }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <div class="bg-royal-900 border border-royal-700 overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="font-semibold text-white mb-4">Управление</h3>
                            <a href="{{ route('admin.tables.index') }}" class="block text-sm text-gold-400 hover:text-gold-300 underline mb-2">Столики</a>
                            <a href="{{ route('admin.bookings.index') }}" class="block text-sm text-gold-400 hover:text-gold-300 underline">Брони гостей</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
