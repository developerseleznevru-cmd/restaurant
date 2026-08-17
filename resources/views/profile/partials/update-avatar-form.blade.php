<section>
    <header>
        <h2 class="text-lg font-medium text-white">
            {{ __('Аватар') }}
        </h2>

        <p class="mt-1 text-sm text-gray-300">
            {{ __('Загрузите фотографию для профиля. JPG, PNG или WebP, до 2 МБ.') }}
        </p>
    </header>

    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div class="flex items-center gap-4">
            <x-avatar :user="$user" class="h-16 w-16 text-xl" />

            <div>
                <input id="avatar" name="avatar" type="file" accept="image/jpeg,image/png,image/webp"
                    class="block w-full text-sm text-gray-300 file:me-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:bg-gold-500 file:text-royal-950 file:font-semibold file:text-xs file:uppercase file:tracking-widest file:hover:bg-gold-400 cursor-pointer">
                <x-input-error class="mt-2" :messages="$errors->get('avatar')" />
            </div>
        </div>

        @if ($user->avatar)
            <label for="remove_avatar" class="inline-flex items-center gap-2">
                <input id="remove_avatar" type="checkbox" name="remove_avatar" value="1"
                    class="rounded border-royal-600 bg-royal-950 text-gold-500 shadow-sm focus:ring-gold-500">
                <span class="text-sm text-gray-300">{{ __('Удалить аватар') }}</span>
            </label>
        @endif

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Сохранить') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-300"
                >{{ __('Сохранено.') }}</p>
            @endif
        </div>
    </form>
</section>
