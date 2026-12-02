@extends('layouts.theme')

@section('title', 'School Packages – The Nice Park')

@section('content')
    <section class="py-12 sm:py-16 bg-cream-bg min-h-[75vh]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-10">
                <span class="inline-block px-4 py-1.5 rounded-full bg-secondary-yellow text-primary-green font-bold text-xs uppercase tracking-wider mb-3 shadow-sm">
                    Educational Visits
                </span>
                <h1 class="text-3xl sm:text-4xl font-extrabold text-primary-green tracking-tight">School &amp; Group Packages</h1>
                <p class="mt-2 text-gray-600">Curated outdoor learning and wildlife experiences for kindergartens, schools, and community groups.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse ($packages as $package)
                    <article class="bg-white rounded-3xl shadow-md hover:shadow-xl border border-primary-green/10 overflow-hidden transition-all duration-300 hover:-translate-y-1 flex flex-col justify-between">
                        <div>
                            <div class="h-52 overflow-hidden bg-cream-bg">
                                <img src="{{ $package->photo_path ? asset('storage/'.$package->photo_path) : asset('images/mini-zoo.jpg') }}"
                                     alt="{{ $package->name }}"
                                     class="w-full h-full object-cover" />
                            </div>
                            <div class="p-6">
                                <div class="text-xs font-bold text-accent-turquoise uppercase tracking-wider mb-1">
                                    Min. {{ $package->min_participants }} Participants
                                </div>
                                <h2 class="text-xl font-extrabold text-primary-green">{{ $package->name }}</h2>
                                <p class="mt-2 text-sm text-gray-600 leading-relaxed">{{ Str::limit($package->description, 110) }}</p>
                            </div>
                        </div>

                        <div class="px-6 pb-6 pt-4 border-t border-gray-100 flex items-center justify-between gap-4">
                            <div>
                                <span class="text-xl font-extrabold text-primary-green">Rp{{ number_format((float) $package->price_per_participant, 0, ',', '.') }}</span>
                                <span class="block text-xs text-gray-500">/ student</span>
                            </div>
                            <a href="{{ route('school-packages.show', $package) }}"
                               class="px-5 py-2.5 rounded-full bg-secondary-yellow hover:bg-accent-turquoise text-primary-green hover:text-white font-bold text-sm shadow-sm transition">
                                Book Package
                            </a>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full bg-white rounded-3xl p-12 text-center text-gray-500">
                        No school packages available yet.
                    </div>
                @endforelse
            </div>

            <div class="mt-10">{{ $packages->links() }}</div>
        </div>
    </section>
@endsection
