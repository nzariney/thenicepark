<button {{ $attributes->merge([
    'type' => 'submit',
    'class' => 'inline-flex items-center justify-center gap-2 px-6 py-3 bg-primary-green hover:bg-accent-turquoise border border-transparent rounded-full font-bold text-sm text-white shadow-md transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-primary-green focus:ring-offset-2 disabled:opacity-50'
]) }}>
    {{ $slot }}
</button>
