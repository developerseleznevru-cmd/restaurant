@props(['user', 'class' => 'h-9 w-9'])

@if ($user->avatar)
    <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}"
        {{ $attributes->merge(['class' => $class.' shrink-0 rounded-full object-cover border border-royal-600']) }}>
@else
    <span {{ $attributes->merge(['class' => $class.' shrink-0 inline-flex items-center justify-center rounded-full bg-royal-700 text-gold-300 font-semibold text-xs']) }}>
        {{ $user->initials() }}
    </span>
@endif
