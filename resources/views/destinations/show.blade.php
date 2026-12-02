@extends('layouts.theme')

@section('title', $destination->name.' – The Nice Park')

@section('content')
    <section class="py-12 sm:py-16 bg-cream-bg min-h-[75vh]">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <a href="{{ route('destinations.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-primary-green hover:text-accent-turquoise mb-6 transition">
                <span>&larr; Back to Destinations</span>
            </a>

            <div class="bg-white rounded-3xl shadow-xl border border-primary-green/10 overflow-hidden">
                <img src="{{ $destination->photo_path ? asset('storage/'.$destination->photo_path) : asset('images/hero.jpg') }}"
                     alt="{{ $destination->name }}"
                     class="w-full h-72 sm:h-80 object-cover" />
                <div class="p-7 sm:p-10">
                    <span class="inline-block px-3.5 py-1 rounded-full bg-secondary-yellow text-primary-green text-xs font-bold uppercase tracking-wider mb-3">
                        Park Zone
                    </span>
                    <h1 class="text-3xl font-extrabold text-primary-green mb-4">{{ $destination->name }}</h1>
                    <p class="text-gray-600 leading-relaxed mb-6">{{ $destination->description }}</p>

                    @if ($destination->facilities && is_array($destination->facilities))
                        <h2 class="text-lg font-extrabold text-primary-green mb-3">Available Facilities</h2>
                        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-8">
                            @foreach ($destination->facilities as $facility)
                                <li class="flex items-center gap-2.5 bg-cream-bg rounded-xl px-4 py-3 text-sm font-semibold text-dark-text">
                                    <svg class="w-4 h-4 text-primary-green shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>{{ $facility }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    <div class="flex flex-wrap gap-3">
                        <a href="{{ route('tickets.index') }}" class="px-6 py-3 rounded-full bg-primary-green hover:bg-accent-turquoise text-white font-bold text-sm transition">
                            Book Park Tickets
                        </a>
                        <a href="{{ route('destinations.index') }}" class="px-6 py-3 rounded-full bg-cream-bg hover:bg-secondary-yellow/40 text-primary-green font-bold text-sm transition">
                            All Destinations
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
