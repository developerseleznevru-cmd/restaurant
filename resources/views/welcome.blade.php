<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Ресторан «Зимний сад»</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-royal-950 text-gray-100">
        <header class="bg-royal-900 border-b border-royal-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                <a href="{{ route('home') }}" class="text-xl font-bold text-gold-400 tracking-tight">Зимний сад</a>
                <div class="flex items-center gap-4 text-sm">
                    @auth
                        <x-avatar :user="auth()->user()" class="h-7 w-7" />
                        @if (auth()->user()->is_admin)
                            <a href="{{ route('admin.bookings.index') }}" class="text-gray-300 hover:text-white">Брони гостей</a>
                            <a href="{{ route('admin.dashboard') }}" class="text-gray-300 hover:text-white">Админ-панель</a>
                        @else
                            <a href="{{ route('bookings.create') }}" class="text-gray-300 hover:text-white">Забронировать</a>
                            <a href="{{ route('bookings.index') }}" class="text-gray-300 hover:text-white">Мои брони</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-gray-300 hover:text-white">Выйти</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-300 hover:text-white">Войти</a>
                        <a href="{{ route('register') }}" class="bg-gold-500 text-royal-950 px-4 py-2 rounded-md font-semibold hover:bg-gold-400">Регистрация</a>
                    @endauth
                </div>
            </div>
        </header>

        <main>
            <section class="bg-gradient-to-b from-royal-800 via-royal-900 to-royal-950 min-h-[64vh] flex items-center">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 w-full text-center">
                    <h1 class="text-4xl sm:text-5xl font-bold tracking-tight text-white">Ресторан «Зимний сад»</h1>
                    <p class="mt-4 text-lg text-gray-300 max-w-2xl mx-auto">
                        Уютная атмосфера зимнего сада: живые растения, тёплый свет и авторская кухня.
                        Бронируйте столик онлайн за пару минут.
                    </p>
                    <div class="mt-8 flex items-center justify-center gap-4">
                        @auth
                            @if (auth()->user()->is_admin)
                                <a href="{{ route('admin.bookings.index') }}" class="bg-gold-500 text-royal-950 font-semibold px-6 py-3 rounded-md hover:bg-gold-400">
                                    Брони гостей
                                </a>
                            @else
                                <a href="{{ route('bookings.create') }}" class="bg-gold-500 text-royal-950 font-semibold px-6 py-3 rounded-md hover:bg-gold-400">
                                    Забронировать столик
                                </a>
                            @endif
                        @else
                            <a href="{{ route('register') }}" class="bg-gold-500 text-royal-950 font-semibold px-6 py-3 rounded-md hover:bg-gold-400 focus:outline-none focus:ring-2 focus:ring-gold-500 focus:ring-offset-2 focus:ring-offset-royal-950">
                                Забронировать столик
                            </a>
                            <a href="{{ route('login') }}" class="border border-royal-600 text-gray-200 font-semibold px-6 py-3 rounded-md hover:bg-royal-800 focus:outline-none focus:ring-2 focus:ring-gold-500 focus:ring-offset-2 focus:ring-offset-royal-950">
                                Войти
                            </a>
                        @endauth
                    </div>
                </div>
            </section>

            <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
                <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-white text-center">Наши столы</h2>
                <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @forelse ($tables as $table)
                        <div class="bg-royal-900 border border-royal-700 rounded-xl shadow-sm overflow-hidden flex flex-col">
                            @if ($table->image_url)
                                <img src="{{ $table->image_url }}" alt="Стол №{{ $table->number }}" class="h-48 w-full object-cover">
                            @else
                                <div class="h-48 bg-royal-800"></div>
                            @endif
                            <div class="p-6 flex flex-col flex-1">
                                <h3 class="font-bold text-white text-lg">Стол №{{ $table->number }}</h3>
                                <p class="mt-2 text-gray-300 text-sm">{{ $table->seats }} мест · {{ $table->location }}</p>
                                <div class="mt-auto pt-6">
                                    <a href="{{ route('bookings.create') }}" class="block text-center bg-gold-500 text-royal-950 font-semibold px-4 py-2 rounded-md hover:bg-gold-400">
                                        Забронировать
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-300 col-span-full text-center">Столы пока не добавлены.</p>
                    @endforelse
                </div>
            </section>

            <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <div class="bg-royal-900 border border-royal-700 rounded-xl shadow-sm p-8">
                        <h2 class="font-semibold text-white text-lg">Адрес</h2>
                        <p class="mt-2 text-gray-300">г. Астрахань, ул. Садовая, 12</p>
                    </div>
                    <div class="bg-royal-900 border border-royal-700 rounded-xl shadow-sm p-8">
                        <h2 class="font-semibold text-white text-lg">Часы работы</h2>
                        <p class="mt-2 text-gray-300">Ежедневно с 12:00 до 23:00</p>
                    </div>
                    <div class="bg-royal-900 border border-royal-700 rounded-xl shadow-sm p-8">
                        <h2 class="font-semibold text-white text-lg">Контакты</h2>
                        <p class="mt-2 text-gray-300">+7 (8512) 00-00-00</p>
                        <p class="text-gray-300">hello@zimsad.ru</p>
                    </div>
                </div>
            </section>
        </main>

        <footer class="border-t border-royal-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 text-sm text-gray-500">
                © {{ now()->year }} Ресторан «Зимний сад»
            </div>
        </footer>
    </body>
</html>
