<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-100 leading-tight">
            Столики
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            @if (session('status'))
                <div class="mb-4 rounded-md bg-royal-800 border border-gold-500/40 p-4 text-sm text-gold-300">
                    {{ session('status') }}
                </div>
            @endif

            <div class="flex justify-end mb-4">
                <a href="{{ route('admin.tables.create') }}"
                    class="inline-flex items-center px-4 py-2 bg-gold-400 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gold-400">
                    Добавить столик
                </a>
            </div>

            <div class="bg-royal-900 border border-royal-700 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead>
                            <tr class="text-left text-gray-400 border-b">
                                <th class="px-6 py-3">№</th>
                                <th class="px-6 py-3">Мест</th>
                                <th class="px-6 py-3">Расположение</th>
                                <th class="px-6 py-3">Активен</th>
                                <th class="px-6 py-3">Броней</th>
                                <th class="px-6 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-royal-800">
                            @foreach ($tables as $table)
                                <tr>
                                    <td class="px-6 py-3 font-medium text-white">{{ $table->number }}</td>
                                    <td class="px-6 py-3">{{ $table->seats }}</td>
                                    <td class="px-6 py-3">{{ $table->location }}</td>
                                    <td class="px-6 py-3">
                                        @if ($table->is_active)
                                            <span class="text-green-600">Да</span>
                                        @else
                                            <span class="text-red-600">Нет</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-3">{{ $table->bookings_count }}</td>
                                    <td class="px-6 py-3 flex gap-3 justify-end">
                                        <a href="{{ route('admin.tables.edit', $table) }}" class="text-gold-400 hover:text-gold-300 underline">Изменить</a>
                                        <form method="POST" action="{{ route('admin.tables.destroy', $table) }}"
                                            onsubmit="return confirm('Удалить стол №{{ $table->number }}? Все его брони будут удалены.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800 underline">Удалить</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
