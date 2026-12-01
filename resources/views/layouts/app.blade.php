<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('site.name') }} — {{ config('site.tagline') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-slate-50 text-slate-800 flex flex-col min-h-screen">
        <div class="flex-1">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white border-b border-slate-200">
                    <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

        <!-- Footer -->
        <footer id="kontak" class="bg-slate-900 text-slate-400 border-t border-slate-800 pt-12 pb-8 mt-12">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 pb-8 border-b border-slate-800 text-xs">
                    <div>
                        <h4 class="text-sm font-bold text-white mb-2">{{ config('site.name') }}</h4>
                        <p class="text-slate-400 leading-relaxed">{{ config('site.tagline') }}</p>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-white mb-2">Alamat & Kontak</h4>
                        <p class="text-slate-400">{{ config('site.address') }}</p>
                        <p class="text-slate-400 mt-1">Telp: {{ config('site.phone') }} | Email: {{ config('site.email') }}</p>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-white mb-2">Tautan Cepat</h4>
                        <div class="flex space-x-4">
                            <a href="{{ route('home') }}" class="hover:text-white">Beranda</a>
                            <a href="{{ route('katalog.index') }}" class="hover:text-white">Katalog</a>
                            <a href="{{ route('rfq.cart') }}" class="hover:text-white">Keranjang RFQ</a>
                            <a href="{{ route('rfq.history') }}" class="hover:text-white">Riwayat</a>
                        </div>
                    </div>
                </div>
                <div class="pt-6 text-center text-xs text-slate-500">
                    &copy; {{ date('Y') }} {{ config('site.name') }}. Seluruh hak cipta dilindungi.
                </div>
            </div>
        </footer>
    </body>
</html>
