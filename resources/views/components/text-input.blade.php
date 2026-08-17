@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-royal-600 bg-royal-950 text-gray-100 placeholder-gray-500 focus:border-gold-500 focus:ring-gold-500 rounded-md shadow-sm']) }}>
