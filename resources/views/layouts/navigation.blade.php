<nav x-data="{ open: false }" class="bg-white border-b border-slate-200 sticky top-0 z-50 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Sisi Kiri: Brand & Menu Utama -->
            <div class="flex items-center">
                <!-- Nama Website (Teks dari .env / config) -->
                <a href="{{ route('home') }}" class="flex items-center space-x-2 shrink-0">
                    <span class="w-8 h-8 rounded-lg bg-navy flex items-center justify-center text-accent font-black text-lg">
                        G
                    </span>
                    <span class="font-bold text-lg text-navy tracking-tight">
                        {{ config('site.name') }}
                    </span>
                </a>

                <!-- Navigasi Desktop -->
                <div class="hidden md:flex md:items-center md:space-x-6 ms-8 text-sm font-medium text-slate-700">
                    <a href="{{ route('home') }}" class="hover:text-accent transition {{ request()->routeIs('home') ? 'text-accent font-semibold' : '' }}">
                        Beranda
                    </a>
                    <a href="{{ route('katalog.index') }}" class="hover:text-accent transition {{ request()->routeIs('katalog.*') ? 'text-accent font-semibold' : '' }}">
                        Katalog
                    </a>
                    <a href="{{ route('home') }}#cara-memesan" class="hover:text-accent transition">
                        Cara Memesan
                    </a>
                    <a href="#kontak" class="hover:text-accent transition">
                        Kontak
                    </a>

                    @auth
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="text-navy font-semibold px-2.5 py-1 rounded bg-navy-50 hover:bg-navy-100 transition">
                                Dashboard Admin
                            </a>
                        @endif
                    @endauth
                </div>
            </div>

            <!-- Sisi Kanan: Status Login, Keranjang RFQ, Aksi -->
            <div class="hidden md:flex md:items-center md:space-x-3">
                @php $cartCount = count(session('rfq_cart', [])); @endphp

                @auth
                    <!-- Riwayat Penawaran -->
                    <a href="{{ route('rfq.history') }}" class="text-sm font-medium text-slate-700 hover:text-navy flex items-center space-x-1 py-1.5 px-3 rounded-md hover:bg-slate-100 transition {{ request()->routeIs('rfq.history') ? 'text-navy font-semibold bg-slate-100' : '' }}">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <span>Riwayat Penawaran</span>
                    </a>
                @endauth

                <!-- Keranjang RFQ dengan Badge Jumlah (tampil untuk tamu maupun pengguna login) -->
                <a href="{{ route('rfq.cart') }}" class="relative inline-flex items-center px-3.5 py-2 text-sm font-semibold rounded-md text-navy bg-slate-100 hover:bg-slate-200 transition border border-slate-200 {{ request()->routeIs('rfq.cart') ? 'ring-2 ring-accent/40' : '' }}">
                    <svg class="w-4 h-4 me-1.5 text-navy" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <span>Keranjang RFQ</span>
                    <span class="ms-1.5 px-1.5 py-0.5 text-xs font-bold rounded-full {{ $cartCount > 0 ? 'bg-accent text-white' : 'bg-slate-300 text-slate-700' }}">
                        {{ $cartCount }}
                    </span>
                </a>

                @auth
                    <!-- Dropdown Pengguna -->
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-slate-200 text-sm font-medium rounded-md text-slate-800 bg-white hover:bg-slate-50 focus:outline-none transition">
                                <div class="text-start">
                                    <span class="font-semibold text-navy">{{ Auth::user()->name }}</span>
                                    <span class="block text-[11px] text-slate-500 font-normal">
                                        {{ Auth::user()->isAdmin() ? 'Admin' : (Auth::user()->company_name ?: 'Klien') }}
                                    </span>
                                </div>
                                <svg class="ms-2 -me-0.5 h-4 w-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="px-4 py-2 border-b border-slate-100 text-xs text-slate-500">
                                Masuk sebagai: <strong class="text-slate-700">{{ Auth::user()->email }}</strong>
                            </div>

                            <x-dropdown-link :href="route('profile.edit')">
                                Profil Pengguna
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                    Keluar
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-navy hover:text-accent px-3 py-2 transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="text-sm font-semibold text-white bg-accent hover:bg-accent-600 px-4 py-2 rounded-md transition shadow-sm">
                        Daftar
                    </a>
                @endauth
            </div>

            <!-- Hamburger Mobile -->
            <div class="-me-2 flex items-center md:hidden">
                <a href="{{ route('rfq.cart') }}" class="relative inline-flex items-center p-2 me-1 text-navy" title="Keranjang RFQ">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <span class="absolute -top-0.5 -right-0.5 px-1.5 py-0.5 text-[10px] font-bold rounded-full {{ $cartCount > 0 ? 'bg-accent text-white' : 'bg-slate-300 text-slate-700' }}">
                        {{ $cartCount }}
                    </span>
                </a>
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-slate-600 hover:text-navy hover:bg-slate-100 focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden md:hidden border-t border-slate-200 bg-white">
        <div class="pt-2 pb-3 space-y-1 px-4 text-sm font-medium">
            <a href="{{ route('home') }}" class="block py-2 text-slate-700 hover:text-accent">
                Beranda
            </a>
            <a href="{{ route('katalog.index') }}" class="block py-2 text-slate-700 hover:text-accent">
                Katalog
            </a>
            <a href="{{ route('home') }}#cara-memesan" class="block py-2 text-slate-700 hover:text-accent">
                Cara Memesan
            </a>
            <a href="#kontak" class="block py-2 text-slate-700 hover:text-accent">
                Kontak
            </a>

            <div class="pt-3 border-t border-slate-100 space-y-1">
                <a href="{{ route('rfq.cart') }}" class="flex items-center justify-between py-2 text-navy font-semibold">
                    <span>Keranjang RFQ</span>
                    <span class="px-2 py-0.5 rounded-full text-xs {{ $cartCount > 0 ? 'bg-accent text-white' : 'bg-slate-200 text-slate-700' }}">{{ $cartCount }}</span>
                </a>
                @auth
                    <a href="{{ route('rfq.history') }}" class="block py-2 text-slate-700 hover:text-navy">
                        Riwayat Penawaran
                    </a>
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="block py-2 text-navy font-bold">
                            Dashboard Admin
                        </a>
                    @endif
                    <a href="{{ route('profile.edit') }}" class="block py-2 text-slate-700 hover:text-navy">
                        Profil Pengguna
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="pt-2">
                        @csrf
                        <button type="submit" class="w-full text-left py-2 text-sm text-red-600 font-medium">
                            Keluar
                        </button>
                    </form>
                @else
                    <div class="pt-2 flex flex-col space-y-2">
                        <a href="{{ route('login') }}" class="text-center py-2 text-navy font-medium border border-slate-200 rounded-md">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="text-center py-2 text-white bg-accent font-semibold rounded-md">
                            Daftar
                        </a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</nav>
