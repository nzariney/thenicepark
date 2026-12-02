@props(['type' => 'primary'])

@php
    $classes = match ($type) {
        'secondary' => 'bg-secondary-yellow hover:bg-accent-turquoise text-primary-green hover:text-white',
        'accent' => 'bg-accent-turquoise hover:bg-primary-green text-white',
        default => 'bg-primary-green hover:bg-accent-turquoise text-white',
    };
@endphp

<a {{ $attributes->merge(['class' => "inline-flex items-center justify-center gap-2 font-semibold py-2.5 px-6 rounded-full shadow-sm transition-all duration-200 {$classes}"]) }}>
    {{ $slot }}
</a>
