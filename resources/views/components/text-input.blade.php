@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge([
    'class' => 'w-full rounded-xl border-gray-200 bg-white text-dark-text placeholder:text-gray-400 shadow-sm focus:border-primary-green focus:ring-primary-green text-sm px-4 py-3 transition'
]) }}>
