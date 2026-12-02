<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
       class="fixed lg:static inset-y-0 left-0 z-50 w-72 bg-primary-green text-white flex flex-col justify-between p-5 transition-transform duration-200 shadow-xl shrink-0 overflow-y-auto">
    <div>
        <div class="flex items-center justify-between pb-5 border-b border-white/15 mb-5">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/logo.png') }}" alt="The Nice Park Logo" class="h-11 w-auto object-contain" />
                <div>
                    <span class="block font-extrabold text-sm leading-tight">The Nice Park</span>
                    <span class="block text-[11px] text-secondary-yellow font-semibold">Admin Console</span>
                </div>
            </a>
            <button type="button" @click="sidebarOpen = false" class="lg:hidden p-1.5 rounded-lg hover:bg-white/10">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        @php
            $sections = [
                'Ringkasan & Keuangan' => [
                    ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'label' => 'Dashboard'],
                    ['route' => 'admin.finance.index', 'match' => 'admin.finance.*', 'label' => 'Data Keuangan & Chart'],
                ],
                'Katalog Wisata' => [
                    ['route' => 'admin.tickets.index', 'match' => 'admin.tickets.*', 'label' => 'Kelola Tiket'],
                    ['route' => 'admin.school-packages.index', 'match' => 'admin.school-packages.*', 'label' => 'Kelola Paket'],
                    ['route' => 'admin.destinations.index', 'match' => 'admin.destinations.*', 'label' => 'Destinasi & Wahana'],
                    ['route' => 'admin.vouchers.index', 'match' => 'admin.vouchers.*', 'label' => 'Promo & Voucher'],
                ],
                'Transaksi & Operasional' => [
                    ['route' => 'admin.school-bookings.index', 'match' => 'admin.school-bookings.*', 'label' => 'Pengajuan Sekolah'],
                    ['route' => 'admin.orders.index', 'match' => 'admin.orders.*', 'label' => 'Data Pesanan'],
                    ['route' => 'admin.payments.index', 'match' => 'admin.payments.*', 'label' => 'Data Pembayaran'],
                    ['route' => 'admin.e-tickets.index', 'match' => 'admin.e-tickets.*', 'label' => 'E-Tiket & Check-In'],
                    ['route' => 'admin.users.index', 'match' => 'admin.users.*', 'label' => 'Data Pengguna'],
                ],
            ];
        @endphp

        <nav class="space-y-5">
            @foreach ($sections as $heading => $items)
                <div>
                    <div class="px-3 mb-2 text-[11px] font-bold uppercase tracking-wider text-white/50">{{ $heading }}</div>
                    <div class="space-y-1">
                        @foreach ($items as $item)
                            @php $active = request()->routeIs($item['match']); @endphp
                            <a href="{{ route($item['route']) }}"
                               class="flex items-center justify-between px-4 py-2.5 rounded-xl text-sm font-semibold transition {{ $active ? 'bg-secondary-yellow text-primary-green shadow-md' : 'text-white/85 hover:bg-white/10 hover:text-white' }}">
                                <span>{{ $item['label'] }}</span>
                                @if ($active)
                                    <span class="w-2 h-2 rounded-full bg-primary-green"></span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </nav>
    </div>

    <div class="pt-5 border-t border-white/15 mt-6 space-y-2 text-xs text-white/75">
        <div class="font-semibold text-white">{{ auth()->user()?->name }}</div>
        <div>{{ auth()->user()?->email }}</div>
        <div class="pt-2 flex gap-2 lg:hidden">
            <a href="{{ route('home') }}" class="px-3 py-1.5 rounded-full bg-white/15 text-white font-semibold">Public Site</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="px-3 py-1.5 rounded-full bg-secondary-yellow text-primary-green font-bold">Log Out</button>
            </form>
        </div>
    </div>
</aside>
