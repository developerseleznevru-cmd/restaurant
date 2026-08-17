<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-100 leading-tight">
            Выбор столика
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-royal-900 border border-royal-700 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
                        <div class="text-sm text-gray-200">
                            <span class="font-medium">{{ $date->translatedFormat('j F Y') }}</span>,
                            {{ $time }}–{{ $date->copy()->setTimeFromTimeString($time)->addMinutes(config('booking.duration_minutes'))->format('H:i') }},
                            гостей: <span class="font-medium">{{ $guests }}</span>
                        </div>
                        <a href="{{ route('bookings.create') }}" class="text-sm text-gold-400 hover:text-gold-300 underline">
                            Изменить параметры
                        </a>
                    </div>

                    @if ($tables->isEmpty())
                        <div class="rounded-md bg-royal-800 border border-amber-500/40 p-6 text-center">
                            <p class="text-amber-300">
                                На выбранное время свободных столиков нет. Попробуйте другое время или другую дату.
                            </p>
                            <a href="{{ route('bookings.create') }}" class="mt-4 inline-block text-sm font-medium text-gold-400 hover:text-gold-300 underline">
                                Вернуться к выбору времени
                            </a>
                        </div>
                    @else
                        <form method="POST" action="{{ route('bookings.store') }}">
                            @csrf
                            <input type="hidden" name="booking_date" value="{{ $date->toDateString() }}">
                            <input type="hidden" name="start_time" value="{{ $time }}">
                            <input type="hidden" name="guests" value="{{ $guests }}">

                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                                @foreach ($tables as $table)
                                    <label class="relative cursor-pointer">
                                        <input type="radio" name="table_id" value="{{ $table->id }}" required
                                            class="peer sr-only" {{ old('table_id') == $table->id ? 'checked' : '' }}>
                                        <div class="border border-royal-700 rounded-lg p-4 hover:border-gold-500 peer-checked:border-gold-400 peer-checked:ring-2 peer-checked:ring-gold-500 transition">
                                            <div class="flex items-center justify-between">
                                                <span class="text-lg font-semibold text-white">Стол №{{ $table->number }}</span>
                                                <svg class="h-5 w-5 text-gold-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                            </div>
                                            <p class="mt-2 text-sm text-gray-300">{{ $table->location }}</p>
                                            <p class="text-sm text-gray-300">Мест: <span class="font-medium">{{ $table->seats }}</span></p>
                                        </div>
                                    </label>
                                @endforeach
                            </div>

                            <div class="mt-6">
                                <x-input-label for="comment" :value="__('Комментарий (пожелания)')" />
                                <textarea id="comment" name="comment" rows="2"
                                    class="mt-1 block w-full rounded-md border-royal-600 bg-royal-950 text-gray-100 shadow-sm focus:border-gold-500 focus:ring-gold-500"
                                    placeholder="Например: столик у окна, детский стульчик">{{ old('comment') }}</textarea>
                                <x-input-error :messages="$errors->get('comment')" class="mt-2" />
                                <x-input-error :messages="$errors->get('table_id')" class="mt-2" />
                            </div>

                            <div class="mt-6">
                                <x-primary-button >
                                    Забронировать
                                </x-primary-button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
