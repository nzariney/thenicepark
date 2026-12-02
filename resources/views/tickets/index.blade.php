@extends('layouts.theme')

@section('title', 'Park Tickets – The Nice Park')

@section('content')
    <section class="py-12 sm:py-16 bg-cream-bg min-h-[75vh]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-10">
                <div>
                    <span class="inline-block px-4 py-1.5 rounded-full bg-secondary-yellow text-primary-green font-bold text-xs uppercase tracking-wider mb-3 shadow-sm">
                        Online Ticketing
                    </span>
                    <h1 class="text-3xl sm:text-4xl font-extrabold text-primary-green tracking-tight">Park Tickets &amp; Passes</h1>
                    <p class="mt-2 text-gray-600">Select your pass, pick a visit date, and pay securely via Midtrans.</p>
                </div>

                {{-- Search & Sort Form --}}
                <form method="GET" action="{{ route('tickets.index') }}" class="flex flex-wrap items-center gap-2.5 bg-white p-2 rounded-2xl shadow-sm border border-primary-green/10">
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Search ticket..."
                           class="rounded-xl border-gray-200 focus:border-primary-green focus:ring-primary-green text-sm px-4 py-2 w-48 sm:w-56" />
                    <select name="sort" class="rounded-xl border-gray-200 focus:border-primary-green focus:ring-primary-green text-sm px-3 py-2">
                        <option value="">Newest</option>
                        <option value="price_asc" @selected(request('sort') === 'price_asc')>Lowest Price</option>
                        <option value="price_desc" @selected(request('sort') === 'price_desc')>Highest Price</option>
                    </select>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-primary-green hover:bg-accent-turquoise text-white font-bold text-sm transition">
                        Filter
                    </button>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse ($tickets as $ticket)
                    <article class="bg-white rounded-3xl shadow-md hover:shadow-xl border border-primary-green/10 overflow-hidden transition-all duration-300 hover:-translate-y-1 flex flex-col justify-between">
                        <div>
                            <div class="relative h-52 overflow-hidden bg-cream-bg">
                                <img src="{{ $ticket->photo_path ? asset('storage/'.$ticket->photo_path) : asset('images/playground.jpg') }}"
                                     alt="{{ $ticket->name }}"
                                     class="w-full h-full object-cover" />
                                @if ($ticket->price_promo)
                                    <span class="absolute top-4 right-4 px-3 py-1 rounded-full bg-secondary-yellow text-primary-green text-xs font-extrabold shadow-sm">
                                        Promo
                                    </span>
                                @endif
                            </div>
                            <div class="p-6">
                                <h2 class="text-xl font-extrabold text-primary-green">{{ $ticket->name }}</h2>
                                <p class="mt-2 text-sm text-gray-600 leading-relaxed">{{ Str::limit($ticket->description, 110) }}</p>
                            </div>
                        </div>

                        <div class="px-6 pb-6 pt-4 border-t border-gray-100 flex items-center justify-between gap-4">
                            <div>
                                @if ($ticket->price_promo)
                                    <span class="block text-xs line-through text-gray-400">Rp{{ number_format((float) $ticket->price_normal, 0, ',', '.') }}</span>
                                    <span class="text-xl font-extrabold text-primary-green">Rp{{ number_format((float) $ticket->price_promo, 0, ',', '.') }}</span>
                                @else
                                    <span class="text-xl font-extrabold text-primary-green">Rp{{ number_format((float) $ticket->price_normal, 0, ',', '.') }}</span>
                                @endif
                            </div>
                            <a href="{{ route('tickets.show', $ticket) }}"
                               class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full bg-secondary-yellow hover:bg-accent-turquoise text-primary-green hover:text-white font-bold text-sm shadow-sm transition">
                                <span>Select Pass</span>
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full bg-white rounded-3xl p-12 text-center text-gray-500 shadow-sm">
                        No active tickets matched your search.
                    </div>
                @endforelse
            </div>

            <div class="mt-10">
                {{ $tickets->withQueryString()->links() }}
            </div>
        </div>
    </section>
@endsection
