<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-100 leading-tight">
            Бронирование столика
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-royal-900 border border-royal-700 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <p class="text-sm text-gray-300 mb-6">
                        Выберите дату, время и количество гостей — мы покажем свободные столики.
                        Продолжительность визита: {{ config('booking.duration_minutes') }} минут.
                    </p>

                    <form method="GET" action="{{ route('bookings.select') }}">
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <x-input-label for="booking_date" :value="__('Дата')" />
                                <x-text-input id="booking_date" class="block mt-1 w-full" type="date" name="booking_date"
                                    min="{{ now()->toDateString() }}"
                                    max="{{ now()->addDays($maxDaysAhead)->toDateString() }}"
                                    value="{{ old('booking_date', now()->toDateString()) }}" required />
                                <x-input-error :messages="$errors->get('booking_date')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="start_time" :value="__('Время')" />
                                <select id="start_time" name="start_time" required
                                    class="block mt-1 w-full rounded-md border-royal-600 bg-royal-950 text-gray-100 shadow-sm focus:border-gold-500 focus:ring-gold-500">
                                    @foreach ($times as $time)
                                        <option value="{{ $time }}" @selected(old('start_time') === $time)>{{ $time }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('start_time')" class="mt-2" />
                            </div>

                            <div>
                                <x-input-label for="guests" :value="__('Гостей')" />
                                <select id="guests" name="guests" required
                                    class="block mt-1 w-full rounded-md border-royal-600 bg-royal-950 text-gray-100 shadow-sm focus:border-gold-500 focus:ring-gold-500">
                                    @for ($i = 1; $i <= $maxGuests; $i++)
                                        <option value="{{ $i }}" @selected((int) old('guests') === $i)>{{ $i }} {{ \Illuminate\Support\Str::plural('гость', $i, ['гость', 'гостя', 'гостей']) }}</option>
                                    @endfor
                                </select>
                                <x-input-error :messages="$errors->get('guests')" class="mt-2" />
                            </div>
                        </div>

                        <div class="mt-6">
                            <x-primary-button >
                                Показать свободные столики
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
