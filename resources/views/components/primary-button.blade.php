<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-4 py-2 bg-gold-500 border border-transparent rounded-md font-semibold text-xs text-royal-950 uppercase tracking-widest hover:bg-gold-400 focus:bg-gold-400 active:bg-gold-600 focus:outline-none focus:ring-2 focus:ring-gold-500 focus:ring-offset-2 focus:ring-offset-royal-950 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
