@props(['href', 'active' => false])

<a href="{{ $href }}" {{ $attributes->merge([
    'class' => $active
        ? 'px-4 py-2 rounded-full bg-primary-green text-white font-semibold text-sm transition-all duration-200 shadow-sm'
        : 'px-4 py-2 rounded-full text-dark-text hover:text-primary-green hover:bg-cream-bg font-medium text-sm transition-all duration-200'
]) }}>
    {{ $slot }}
</a>
