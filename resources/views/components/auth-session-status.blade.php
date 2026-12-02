@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'rounded-2xl bg-cream-bg border border-primary-green/20 px-4 py-3 font-medium text-sm text-primary-green']) }}>
        {{ $status }}
    </div>
@endif
