<button {{ $attributes->merge([
    'type' => 'button',
    'class' => 'inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-cream-bg hover:bg-secondary-yellow/40 border border-primary-green/15 rounded-full font-semibold text-sm text-primary-green shadow-sm transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-primary-green focus:ring-offset-2 disabled:opacity-50'
]) }}>
    {{ $slot }}
</button>
