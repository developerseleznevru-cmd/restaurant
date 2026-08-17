@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-gold-400 text-start text-base font-medium text-gold-300 bg-royal-800 focus:outline-none focus:text-gold-400 focus:bg-royal-700 focus:border-gold-500 transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-300 hover:text-white hover:bg-royal-800 hover:border-royal-600 focus:outline-none focus:text-white focus:bg-royal-800 focus:border-royal-600 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
