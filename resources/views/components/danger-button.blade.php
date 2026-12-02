<button {{ $attributes->merge([
    'type' => 'submit',
    'class' => 'inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-red-600 hover:bg-red-700 border border-transparent rounded-full font-semibold text-sm text-white shadow-sm transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2'
]) }}>
    {{ $slot }}
</button>
