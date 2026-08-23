<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-100 leading-tight">
            Столик №{{ $table->number }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-royal-900 border border-royal-700 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.tables.update', $table) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div>
                            <x-input-label for="number" :value="__('Номер столика')" />
                            <x-text-input id="number" class="block mt-1 w-full" type="number" name="number" :value="old('number', $table->number)" required autofocus />
                            <x-input-error :messages="$errors->get('number')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="seats" :value="__('Количество мест')" />
                            <x-text-input id="seats" class="block mt-1 w-full" type="number" name="seats" :value="old('seats', $table->seats)" min="1" max="30" required />
                            <x-input-error :messages="$errors->get('seats')" class="mt-2" />
                        </div>

                        <div class="mt-4">
                            <x-input-label for="location" :value="__('Расположение')" />
                            <select id="location" name="location" required
                                class="block mt-1 w-full rounded-md border-royal-600 bg-royal-950 text-gray-100 shadow-sm focus:border-gold-500 focus:ring-gold-500">
                                @foreach ($locations as $location)
                                    <option value="{{ $location }}" @selected(old('location', $table->location) === $location)>{{ $location }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('location')" class="mt-2" />
                        </div>

                        <div class="mt-4" x-data="{ fileName: '' }">
                            <x-input-label for="image" :value="__('Фото столика')" />
                            @if ($table->image_url)
                                <div class="mt-2 mb-3">
                                    <img src="{{ $table->image_url }}" alt="Фото стола №{{ $table->number }}" class="w-full max-h-48 object-cover rounded-md border border-royal-700">
                                </div>
                            @endif
                            <label for="image"
                                class="mt-2 inline-flex items-center px-4 py-2 bg-gold-500 border border-transparent rounded-md font-semibold text-xs text-royal-950 uppercase tracking-widest hover:bg-gold-400 focus:bg-gold-400 active:bg-gold-600 focus:outline-none focus:ring-2 focus:ring-gold-500 focus:ring-offset-2 focus:ring-offset-royal-950 transition ease-in-out duration-150 cursor-pointer">
                                Выберите файл
                            </label>
                            <input id="image" type="file" accept="image/jpeg,image/png,image/webp" name="image" class="hidden" @change="fileName = $event.target.files[0]?.name ?? ''">
                            <span class="mt-2 block text-sm text-gray-300" x-text="fileName || 'Файл не выбран'"></span>
                            <x-input-error :messages="$errors->get('image')" class="mt-2" />

                            @if ($table->image_url)
                                <label class="mt-3 inline-flex items-center">
                                    <input type="checkbox" class="rounded border-royal-600 text-red-600 shadow-sm focus:ring-red-500" name="remove_image" value="1">
                                    <span class="ms-2 text-sm text-red-300">Удалить текущее фото</span>
                                </label>
                            @endif
                        </div>

                        <div class="mt-4">
                            <label for="is_active" class="inline-flex items-center">
                                <input id="is_active" type="checkbox" class="rounded border-royal-600 text-gold-400 shadow-sm focus:ring-gold-500" name="is_active" value="1" @checked(old('is_active', $table->is_active))>
                                <span class="ms-2 text-sm text-gray-300">Столик доступен для бронирования</span>
                            </label>
                        </div>

                        <div class="mt-6 flex items-center gap-4">
                            <x-primary-button >
                                Сохранить
                            </x-primary-button>
                            <a href="{{ route('admin.tables.index') }}" class="text-sm text-gray-300 hover:text-white underline">Отмена</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
