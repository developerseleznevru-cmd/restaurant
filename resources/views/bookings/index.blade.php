<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-100 leading-tight">
            Мои брони
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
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

            <div class="flex justify-end mb-4">
                <x-primary-button  onclick="window.location='{{ route('bookings.create') }}'">
                    Забронировать столик
                </x-primary-button>
            </div>

            @if ($upcoming->isEmpty())
                <div class="bg-royal-900 border border-royal-700 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-12 text-center text-gray-400">
                        У вас пока нет броней.
                        <a href="{{ route('bookings.create') }}" class="text-gold-400 underline">Забронировать столик</a>
                    </div>
                </div>
            @else
                <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wide mb-3">Предстоящие</h3>
                <div class="space-y-4 mb-8">
                    @foreach ($upcoming as $booking)
                        @include('bookings.partials.card', ['booking' => $booking])
                    @endforeach
                </div>
            @endif

            @if ($past->isNotEmpty())
                <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wide mb-3">Прошедшие</h3>
                <div class="space-y-4">
                    @foreach ($past as $booking)
                        @include('bookings.partials.card', ['booking' => $booking])
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
