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
            <section class="bg-gradient-to-b from-royal-900 to-royal-950">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 text-center">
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
                            <a href="{{ route('register') }}" class="bg-gold-500 text-royal-950 font-semibold px-6 py-3 rounded-md hover:bg-gold-400">
                                Забронировать столик
                            </a>
                            <a href="{{ route('login') }}" class="border border-royal-600 text-gray-200 font-semibold px-6 py-3 rounded-md hover:bg-royal-800">
                                Войти
                            </a>
                        @endauth
                    </div>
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
