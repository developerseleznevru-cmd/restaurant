@props(['status'])

@php
    $status = $status instanceof \App\Enums\BookingStatus ? $status : \App\Enums\BookingStatus::from($status);

    $colors = [
        'new' => 'bg-blue-100 text-blue-800',
        'confirmed' => 'bg-green-100 text-green-800',
        'cancelled' => 'bg-red-100 text-red-800',
        'completed' => 'bg-gray-200 text-gray-800',
        'no_show' => 'bg-amber-100 text-amber-800',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium '.$colors[$status->value]]) }}>
    {{ $status->label() }}
</span>
