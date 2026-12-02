@extends('layouts.theme')

@section('title', 'Destinations – The Nice Park')

@section('content')
    <section class="py-12 sm:py-16 bg-cream-bg min-h-[75vh]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-10">
                <span class="inline-block px-4 py-1.5 rounded-full bg-accent-turquoise/15 text-primary-green font-bold text-xs uppercase tracking-wider mb-3">
                    Explore The Park
                </span>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-primary-green tracking-tight">Park Attractions &amp; Zones</h1>
                <p class="mt-2 text-gray-600">Discover every family zone inside The Nice Park – Playground &amp; Mini Zoo.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse ($destinations as $dest)
                    <article class="bg-white rounded-3xl shadow-md hover:shadow-xl border border-primary-green/10 overflow-hidden transition-all duration-300 hover:-translate-y-1 flex flex-col justify-between">
                        <div>
                            <div class="h-56 overflow-hidden bg-cream-bg">
                                <img src="{{ $dest->photo_path ? asset('storage/'.$dest->photo_path) : asset('images/hero.jpg') }}"
                                     alt="{{ $dest->name }}"
                                     class="w-full h-full object-cover" />
                            </div>
                            <div class="p-6">
                                <h2 class="text-xl font-extrabold text-primary-green">{{ $dest->name }}</h2>
                                <p class="mt-2 text-sm text-gray-600 leading-relaxed">{{ Str::limit($dest->description, 120) }}</p>
                            </div>
                        </div>
                        <div class="px-6 pb-6 pt-3">
                            <a href="{{ route('destinations.show', $dest) }}"
                               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-primary-green hover:bg-accent-turquoise text-white text-sm font-bold transition">
                                <span>Explore Zone</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full bg-white rounded-3xl p-12 text-center text-gray-500">
                        No destinations available yet.
                    </div>
                @endforelse
            </div>

            <div class="mt-10">{{ $destinations->links() }}</div>
        </div>
    </section>
@endsection
