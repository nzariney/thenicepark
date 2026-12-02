<!-- resources/views/components/card.blade.php -->
@props(['image', 'title', 'alt' => 'Image'])
<div class="relative group overflow-hidden rounded-lg shadow-lg hover:shadow-2xl transition-shadow">
    <img src="{{ $image }}" alt="{{ $alt }}" class="w-full h-48 object-cover group-hover:scale-105 transition-transform">
    <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 flex items-center justify-center">
        <span class="text-white text-lg font-semibold opacity-0 group-hover:opacity-100 transition-opacity">{{ $title }}</span>
    </div>
</div>
