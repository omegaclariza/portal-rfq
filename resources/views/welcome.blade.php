<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('site.name') }} — {{ config('site.tagline') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    <!-- Scripts and Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-50 text-slate-800">
    <!-- Navbar Tetap di Atas -->
    @include('layouts.navigation')

    @if (session('success'))
        <div class="bg-emerald-50 border-b border-emerald-200 text-emerald-800 text-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex items-center justify-between gap-4">
                <span>{{ session('success') }}</span>
                <a href="{{ route('rfq.cart') }}" class="font-bold underline hover:text-emerald-900 text-xs shrink-0">Lihat Keranjang RFQ &rarr;</a>
            </div>
        </div>
    @endif

    @if (session('warning'))
        <div class="bg-amber-50 border-b border-amber-200 text-amber-800 text-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
                {{ session('warning') }}
            </div>
        </div>
    @endif

    <!-- Hero Section dengan Latar Biru Tua & Pola Garis Topografi -->
    <header class="relative bg-navy text-white overflow-hidden">
        <!-- SVG Pola Garis Topografi / Kontur Elevasi -->
        <div class="absolute inset-0 pointer-events-none opacity-20">
            <svg class="w-full h-full object-cover" viewBox="0 0 1200 800" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M-100,100 C200,50 400,250 700,180 C1000,110 1100,300 1300,200" stroke="#FFFFFF" stroke-width="1.5" stroke-dasharray="4 4" />
                <path d="M-100,220 C250,160 450,380 750,290 C1050,200 1150,420 1300,320" stroke="#FFFFFF" stroke-width="2" />
                <path d="M-100,340 C300,270 500,510 800,400 C1100,290 1200,540 1300,440" stroke="#FFFFFF" stroke-width="1.5" />
                <path d="M-100,460 C350,380 550,640 850,510 C1150,380 1250,660 1300,560" stroke="#F28C28" stroke-width="2" opacity="0.6" />
                <path d="M-100,580 C400,490 600,770 900,620 C1200,470 1300,780 1300,680" stroke="#FFFFFF" stroke-width="1.5" />
                <path d="M-100,700 C450,600 650,900 950,730 C1250,560 1350,900 1300,800" stroke="#FFFFFF" stroke-width="2" />
                <circle cx="950" cy="250" r="120" stroke="#FFFFFF" stroke-width="1" stroke-dasharray="6 6" />
                <circle cx="950" cy="250" r="80" stroke="#F28C28" stroke-width="1.5" opacity="0.5" />
                <circle cx="950" cy="250" r="40" stroke="#FFFFFF" stroke-width="1" />
            </svg>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-28 lg:py-32">
            <div class="max-w-3xl">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold tracking-wider uppercase bg-white/10 text-accent border border-white/20 mb-6">
                    Penyedia Alat Konstruksi & Survei Terpercaya
                </span>
                <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-extrabold text-white tracking-tight leading-tight">
                    Alat Survei dan Perlengkapan Proyek untuk Kebutuhan Lapangan Anda
                </h1>
                <p class="mt-6 text-base sm:text-lg text-slate-300 leading-relaxed max-w-2xl">
                    Kami menyediakan instrumen survei presisi tinggi, alat uji mutu konstruksi, dan perlengkapan keselamatan kerja berstandar industri untuk mendukung kelancaran proyek Anda.
                </p>

                <div class="mt-8 sm:mt-10 flex flex-wrap gap-4">
                    <a href="{{ route('katalog.index') }}"
                       class="inline-flex items-center justify-center px-6 py-3.5 rounded-lg text-base font-bold text-white bg-accent hover:bg-accent-600 shadow-lg shadow-accent/20 transition transform active:scale-95">
                        <svg class="w-5 h-5 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                        </svg>
                        Lihat Katalog
                    </a>
                    <a href="{{ route('katalog.index') }}"
                       class="inline-flex items-center justify-center px-6 py-3.5 rounded-lg text-base font-bold text-white bg-white/10 hover:bg-white/20 backdrop-blur border border-white/30 transition transform active:scale-95">
                        <svg class="w-5 h-5 me-2 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Minta Penawaran
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Tiga Keunggulan dengan Ikon SVG Heroicons -->
    <section class="py-12 bg-white border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Keunggulan 1: Produk Lengkap -->
                <div class="flex items-start space-x-4 p-4 rounded-xl bg-slate-50 border border-slate-100">
                    <div class="w-12 h-12 rounded-xl bg-navy-100 text-navy flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-navy">Produk Lengkap</h3>
                        <p class="mt-1 text-sm text-slate-600 leading-relaxed">
                            Mulai dari instrumen survei geodesi, peralatan uji beton & tanah, hingga perlengkapan APD keselamatan proyek siap pakai.
                        </p>
                    </div>
                </div>

                <!-- Keunggulan 2: Penawaran Harga Resmi (SPH PDF) -->
                <div class="flex items-start space-x-4 p-4 rounded-xl bg-slate-50 border border-slate-100">
                    <div class="w-12 h-12 rounded-xl bg-accent-100 text-accent-700 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-navy">Penawaran Harga Resmi (SPH PDF)</h3>
                        <p class="mt-1 text-sm text-slate-600 leading-relaxed">
                            Dapatkan dokumen Surat Penawaran Harga (SPH) resmi berformat PDF lengkap dengan rincian teknis dan masa berlaku penawaran.
                        </p>
                    </div>
                </div>

                <!-- Keunggulan 3: Respons Cepat -->
                <div class="flex items-start space-x-4 p-4 rounded-xl bg-slate-50 border border-slate-100">
                    <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-navy">Respons Cepat</h3>
                        <p class="mt-1 text-sm text-slate-600 leading-relaxed">
                            Permintaan penawaran harga Anda ditangani langsung oleh staf teknis kami untuk mempercepat proses pengadaan tender proyek.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Empat Kartu Kategori -->
    <section class="py-16 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-8">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-accent">Katalog Utama</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-navy mt-1">Kategori Perlengkapan Proyek</h2>
                </div>
                <a href="{{ route('katalog.index') }}" class="mt-3 sm:mt-0 text-sm font-semibold text-navy hover:text-accent flex items-center">
                    Lihat Semua Produk &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($categories as $cat)
                    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col justify-between">
                        <div>
                            <!-- Placeholder Banner Kategori -->
                            <div class="h-32">
                                <x-product-placeholder :category="$cat" class="w-full h-full" />
                            </div>
                            <div class="p-5">
                                <h3 class="text-lg font-bold text-navy">{{ $cat->name }}</h3>
                                <p class="text-xs text-slate-500 mt-1">
                                    {{ $cat->products_count ?? $cat->products()->count() }} Produk terdaftar
                                </p>
                                <p class="text-xs text-slate-600 mt-3 line-clamp-2">
                                    @if(str_contains($cat->slug, 'survei'))
                                        Instrumen pengukuran sudut, jarak, elevasi, dan pemetaan geodesi akurasi milimeter.
                                    @elseif(str_contains($cat->slug, 'uji'))
                                        Peralatan uji kualitas mutu beton segar, kuat tekan, dan kontrol lapangan.
                                    @elseif(str_contains($cat->slug, 'k3'))
                                        Perlindungan diri standar keselamatan kerja konstruksi untuk tim lapangan.
                                    @else
                                        Perlengkapan penanda, pita ukur serat kaca, dan aksesoris penunjang survei.
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="p-5 pt-0">
                            <a href="{{ route('katalog.index', ['kategori' => $cat->slug]) }}"
                               class="w-full inline-flex items-center justify-center px-4 py-2 rounded-lg text-xs font-bold text-navy bg-slate-100 hover:bg-navy hover:text-white transition">
                                Buka Kategori
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Delapan Produk Unggulan -->
    <section class="py-16 bg-white border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-10">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-accent">Pilihan Lapangan</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-navy mt-1">Produk Unggulan</h2>
                    <p class="text-sm text-slate-600 mt-1">Spesifikasi teknis alat proyek siap diajukan untuk penawaran harga resmi.</p>
                </div>
                <a href="{{ route('katalog.index') }}" class="mt-4 sm:mt-0 inline-flex items-center text-sm font-bold text-white bg-navy hover:bg-navy-700 px-4 py-2 rounded-lg transition">
                    Buka Seluruh Katalog &rarr;
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($products as $prod)
                    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col justify-between">
                        <div>
                            <!-- Placeholder SVG per Kategori (tanpa download internet) -->
                            <div class="h-44 w-full">
                                <x-product-placeholder :category="$prod->category" class="w-full h-full" />
                            </div>

                            <div class="p-5">
                                <div class="flex items-center justify-between text-xs mb-1">
                                    <span class="font-semibold text-accent uppercase tracking-wider text-[11px]">
                                        {{ $prod->category->name }}
                                    </span>
                                    <span class="px-2 py-0.5 rounded-full font-bold text-[10px] {{ $prod->stock_status === 'tersedia' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-700' }}">
                                        {{ $prod->stock_status === 'tersedia' ? 'Tersedia' : 'Habis' }}
                                    </span>
                                </div>

                                <a href="{{ route('katalog.show', $prod->sku) }}" class="block">
                                    <h3 class="text-base font-bold text-navy hover:text-accent transition line-clamp-1">
                                        {{ $prod->name }}
                                    </h3>
                                </a>

                                <p class="text-xs font-mono text-slate-400 mt-0.5">SKU: {{ $prod->sku }}</p>

                                <p class="text-xs text-slate-600 mt-3 line-clamp-2 leading-relaxed">
                                    {{ $prod->description }}
                                </p>
                            </div>
                        </div>

                        <div class="p-5 pt-0 border-t border-slate-100 mt-4 flex items-center justify-between gap-2">
                            <a href="{{ route('katalog.show', $prod->sku) }}"
                               class="text-xs font-semibold text-navy hover:underline py-2">
                                Detail Teknis
                            </a>

                            <form method="POST" action="{{ route('rfq.cart.add') }}" class="inline">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $prod->id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit"
                                        class="inline-flex items-center px-3 py-1.5 rounded-md text-xs font-bold text-white {{ $prod->stock_status === 'tersedia' ? 'bg-navy hover:bg-navy-700' : 'bg-slate-300 cursor-not-allowed' }} transition"
                                        {{ $prod->stock_status === 'habis' ? 'disabled' : '' }}>
                                    {{ $prod->stock_status === 'tersedia' ? 'Tambah ke Keranjang RFQ' : 'Stok Habis' }}
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Cara Memesan (3 Langkah) -->
    <section id="cara-memesan" class="py-20 bg-slate-50 border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-2xl mx-auto mb-14">
                <span class="text-xs font-bold uppercase tracking-wider text-accent">Prosedur Kemitraan B2B</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-navy mt-1">Cara Memesan & Permintaan Penawaran</h2>
                <p class="text-sm text-slate-600 mt-2">Alur pengadaan alat survei dan konstruksi yang ringkas, transparan, dan berkekuatan hukum.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 relative">
                <!-- Garis Penghubung Desktop -->
                <div class="hidden md:block absolute top-1/2 left-1/4 right-1/4 h-0.5 bg-slate-200 -translate-y-8 z-0"></div>

                <!-- Langkah 1 -->
                <div class="relative z-10 bg-white p-8 rounded-2xl border border-slate-200 text-center shadow-sm">
                    <div class="w-16 h-16 rounded-2xl bg-navy text-accent flex items-center justify-center font-black text-2xl mx-auto mb-5 shadow-md">
                        1
                    </div>
                    <h3 class="text-lg font-bold text-navy">Pilih Produk</h3>
                    <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                        Pilih instrumen survei, alat uji laboratorium/lapangan, atau perlengkapan K3 yang dibutuhkan lalu masukkan ke Keranjang RFQ.
                    </p>
                </div>

                <!-- Langkah 2 -->
                <div class="relative z-10 bg-white p-8 rounded-2xl border border-slate-200 text-center shadow-sm">
                    <div class="w-16 h-16 rounded-2xl bg-accent text-white flex items-center justify-center font-black text-2xl mx-auto mb-5 shadow-md">
                        2
                    </div>
                    <h3 class="text-lg font-bold text-navy">Ajukan Penawaran</h3>
                    <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                        Lengkapi informasi perusahaan, alamat pengiriman lokasi proyek, dan catatan spesifikasi khusus yang diinginkan secara online.
                    </p>
                </div>

                <!-- Langkah 3 -->
                <div class="relative z-10 bg-white p-8 rounded-2xl border border-slate-200 text-center shadow-sm">
                    <div class="w-16 h-16 rounded-2xl bg-navy text-emerald-400 flex items-center justify-center font-black text-2xl mx-auto mb-5 shadow-md">
                        3
                    </div>
                    <h3 class="text-lg font-bold text-navy">Terima SPH</h3>
                    <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                        Tim sales memproses penawaran dan menerbitkan dokumen Surat Penawaran Harga (SPH) resmi berformat PDF yang dapat langsung diunduh.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Banner Ajakan Daftar Akun Perusahaan -->
    <section class="bg-navy py-16 text-white relative overflow-hidden">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight">
                Siap Memulai Pengadaan Perlengkapan Proyek Anda?
            </h2>
            <p class="mt-4 text-base sm:text-lg text-slate-300 max-w-2xl mx-auto">
                Daftarkan akun perusahaan kontraktor atau konsultan Anda sekarang untuk memperoleh akses penuh pengajuan harga penawaran dan SPH resmi.
            </p>

            <div class="mt-8 flex flex-wrap justify-center gap-4">
                <a href="{{ route('register') }}"
                   class="inline-flex items-center px-6 py-3.5 rounded-lg text-sm font-bold text-navy bg-accent hover:bg-accent-600 transition shadow-lg">
                    Daftar Akun Perusahaan
                </a>
                <a href="#kontak"
                   class="inline-flex items-center px-6 py-3.5 rounded-lg text-sm font-bold text-white bg-white/10 hover:bg-white/20 border border-white/20 transition">
                    Hubungi Layanan Sales
                </a>
            </div>
        </div>
    </section>

    <!-- Footer dengan Data Lengkap dari .env (#kontak) -->
    <footer id="kontak" class="bg-slate-900 text-slate-400 border-t border-slate-800 pt-16 pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-10 pb-12 border-b border-slate-800">
                <!-- Info Perusahaan -->
                <div class="md:col-span-2 space-y-4">
                    <div class="flex items-center space-x-2">
                        <span class="w-8 h-8 rounded-lg bg-accent flex items-center justify-center text-navy font-black text-lg">
                            G
                        </span>
                        <span class="text-xl font-bold text-white tracking-tight">
                            {{ config('site.name') }}
                        </span>
                    </div>
                    <p class="text-sm text-slate-400 leading-relaxed max-w-md">
                        {{ config('site.tagline') }}. Mitra tepercaya kontraktor, konsultan, dan surveyor untuk pengadaan alat survei geodesi, pengujian konstruksi, dan keselamatan proyek.
                    </p>
                </div>

                <!-- Kontak Resmi dari .env -->
                <div>
                    <h4 class="text-sm font-bold text-white uppercase tracking-wider mb-4">Kontak Resmi</h4>
                    <ul class="space-y-3 text-sm">
                        <li class="flex items-start space-x-2">
                            <svg class="w-5 h-5 text-accent shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>{{ config('site.address') }}</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <svg class="w-5 h-5 text-accent shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <span>{{ config('site.phone') }}</span>
                        </li>
                        <li class="flex items-center space-x-2">
                            <svg class="w-5 h-5 text-accent shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <span>{{ config('site.email') }}</span>
                        </li>
                    </ul>
                </div>

                <!-- Tautan Menu Cepat -->
                <div>
                    <h4 class="text-sm font-bold text-white uppercase tracking-wider mb-4">Navigasi</h4>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition">Beranda</a></li>
                        <li><a href="{{ route('katalog.index') }}" class="hover:text-white transition">Katalog Produk</a></li>
                        <li><a href="#cara-memesan" class="hover:text-white transition">Cara Memesan</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-white transition">Masuk Akun</a></li>
                        <li><a href="{{ route('register') }}" class="hover:text-white transition">Pendaftaran Klien</a></li>
                    </ul>
                </div>
            </div>

            <div class="pt-8 text-center text-xs text-slate-500">
                &copy; {{ date('Y') }} {{ config('site.name') }}. Seluruh hak cipta dilindungi.
            </div>
        </div>
    </footer>
</body>
</html>
