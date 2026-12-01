<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-2xl text-navy leading-tight">
            Dashboard Admin
        </h2>
    </x-slot>

    <div class="py-10 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            {{-- Statistik Ringkas --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Permintaan (RFQ)</p>
                    <p class="text-3xl font-extrabold text-navy mt-2">{{ $totalRfq }}</p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider">Total Klien Terdaftar</p>
                    <p class="text-3xl font-extrabold text-navy mt-2">{{ $totalKlien }}</p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <p class="text-xs font-bold text-amber-600 uppercase tracking-wider">Menunggu Diproses</p>
                    <p class="text-3xl font-extrabold text-amber-600 mt-2">{{ $menunggu }}</p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <p class="text-xs font-bold text-blue-600 uppercase tracking-wider">Sedang Diproses</p>
                    <p class="text-3xl font-extrabold text-blue-600 mt-2">{{ $diproses }}</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                <h3 class="text-base font-bold text-navy">Selamat Datang, {{ auth()->user()->name }}</h3>
                <p class="text-sm text-slate-600 mt-1">
                    Anda masuk sebagai <strong>Admin</strong> pada sistem pengadaan alat survei dan perlengkapan proyek {{ config('site.name') }}. Gunakan navigasi di atas untuk meninjau katalog dan kelola pengajuan penawaran harga.
                </p>
            </div>
        </div>
    </div>
</x-app-layout>
