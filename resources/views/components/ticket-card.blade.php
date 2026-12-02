@props([
    'name' => '',
    'subtitle' => '',
    'price' => '',
    'unit' => '/ person',
    'features' => [],
    'featured' => false,
    'badge' => 'Popular',
    'ctaText' => 'Book Ticket',
    'ctaLink' => '#',
])

<div class="relative rounded-3xl p-8 transition-all duration-300 hover:-translate-y-1 flex flex-col justify-between {{ $featured ? 'bg-primary-green text-white shadow-2xl ring-4 ring-secondary-yellow/60' : 'bg-white text-dark-text shadow-lg border border-gray-100 hover:shadow-xl' }}">
    @if ($featured)
        <span class="absolute -top-3.5 right-6 px-4 py-1 rounded-full bg-secondary-yellow text-primary-green text-xs font-extrabold uppercase tracking-wider shadow-md">
            {{ $badge }}
        </span>
    @endif

    <div>
        <h3 class="text-xl font-bold {{ $featured ? 'text-white' : 'text-primary-green' }}">{{ $name }}</h3>
        @if ($subtitle)
            <p class="mt-1 text-sm {{ $featured ? 'text-white/80' : 'text-gray-500' }}">{{ $subtitle }}</p>
        @endif

        <div class="mt-6 flex items-baseline gap-1.5">
            <span class="text-3xl sm:text-4xl font-extrabold {{ $featured ? 'text-secondary-yellow' : 'text-primary-green' }}">
                {{ $price }}
            </span>
            <span class="text-sm {{ $featured ? 'text-white/75' : 'text-gray-500' }}">{{ $unit }}</span>
        </div>

        @if (! empty($features))
            <ul class="mt-6 space-y-3 text-sm {{ $featured ? 'text-white/90' : 'text-gray-600' }}">
                @foreach ($features as $feature)
                    <li class="flex items-center gap-2.5">
                        <span class="w-5 h-5 rounded-full flex items-center justify-center shrink-0 {{ $featured ? 'bg-white/15 text-secondary-yellow' : 'bg-cream-bg text-primary-green' }}">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                            </svg>
                        </span>
                        <span>{{ $feature }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>

    <div class="mt-8">
        <a href="{{ $ctaLink }}"
           class="w-full inline-flex items-center justify-center gap-2 font-bold text-sm py-3.5 px-6 rounded-full transition-all duration-200 {{ $featured ? 'bg-secondary-yellow hover:bg-accent-turquoise text-primary-green hover:text-white shadow-md' : 'bg-primary-green hover:bg-accent-turquoise text-white' }}">
            <span>{{ $ctaText }}</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
            </svg>
        </a>
    </div>
</div>
