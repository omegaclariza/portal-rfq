<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="font-extrabold text-2xl text-navy leading-tight">
                    Keranjang RFQ (Permintaan Penawaran)
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Tinjau jumlah alat survei dan perlengkapan proyek sebelum mengajukan penawaran harga resmi.
                </p>
            </div>

            <a href="{{ route('katalog.index') }}" class="inline-flex items-center text-xs font-bold text-navy hover:text-accent">
                &larr; Lanjut Pilih Produk Lain
            </a>
        </div>
    </x-slot>

    <div class="py-10 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center space-x-2">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('warning'))
                <div class="mb-6 p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-sm flex items-center space-x-2">
                    <svg class="w-5 h-5 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <span>{{ session('warning') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (empty($cartItems))
                <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center text-slate-500 shadow-sm max-w-2xl mx-auto">
                    <div class="w-16 h-16 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-navy">Keranjang RFQ Anda Masih Kosong</h3>
                    <p class="text-xs text-slate-500 mt-1 max-w-md mx-auto">
                        Silakan buka katalog produk untuk memilih alat survei, alat uji konstruksi, perlengkapan K3, atau alat bantu lapangan yang ingin Anda ajukan penawaran.
                    </p>
                    <a href="{{ route('katalog.index') }}"
                       class="mt-6 inline-flex items-center px-6 py-3 rounded-lg text-sm font-bold text-white bg-navy hover:bg-navy-700 transition shadow-sm">
                        Buka Katalog Produk &rarr;
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                    <!-- Daftar Barang -->
                    <div class="lg:col-span-8">
                        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                                <h2 class="font-bold text-base text-navy">Daftar Item Permintaan Penawaran</h2>
                                <span class="text-xs text-slate-500 font-semibold">{{ count($cartItems) }} Item</span>
                            </div>

                            <form method="POST" action="{{ route('rfq.cart.update') }}" id="cart-form">
                                @csrf
                                <div class="divide-y divide-slate-100">
                                    @foreach ($cartItems as $item)
                                        @php $p = $item['product']; @endphp
                                        <div class="p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                                            <div class="flex items-start space-x-4">
                                                <div class="w-16 h-16 rounded-lg overflow-hidden shrink-0 border border-slate-200">
                                                    <x-product-placeholder :category="$p->category" :compact="true" class="w-full h-full" />
                                                </div>

                                                <div>
                                                    <span class="text-[10px] font-bold text-accent uppercase tracking-wider">
                                                        {{ $p->category->name }}
                                                    </span>
                                                    <h3 class="text-sm font-bold text-navy hover:text-accent">
                                                        <a href="{{ route('katalog.show', $p->sku) }}">{{ $p->name }}</a>
                                                    </h3>
                                                    <p class="text-xs font-mono text-slate-400 mt-0.5">SKU: {{ $p->sku }}</p>

                                                    <div class="mt-1">
                                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $p->stock_status === 'tersedia' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-700' }}">
                                                            {{ $p->stock_status === 'tersedia' ? 'Tersedia' : 'Habis' }}
                                                        </span>
                                                    </div>

                                                    @if (!empty($item['note']))
                                                        <p class="text-xs text-slate-500 mt-2 bg-slate-50 p-2 rounded border border-slate-100">
                                                            Catatan: <span class="italic text-slate-700">{{ $item['note'] }}</span>
                                                        </p>
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="flex items-center space-x-3 self-end sm:self-center">
                                                <div class="flex items-center space-x-2">
                                                    <label for="qty-{{ $p->id }}" class="text-xs text-slate-500">Jumlah:</label>
                                                    <input id="qty-{{ $p->id }}"
                                                           type="number"
                                                           name="quantities[{{ $p->id }}]"
                                                           value="{{ old('quantities.' . $p->id, $item['quantity']) }}"
                                                           min="1"
                                                           required
                                                           class="w-20 border-slate-300 rounded-lg text-sm text-center font-bold text-navy focus:ring-accent focus:border-accent">
                                                </div>

                                                <button type="submit" form="delete-item-{{ $p->id }}"
                                                        class="inline-flex items-center px-2.5 py-2 text-xs font-semibold text-red-600 hover:text-red-700 rounded-lg hover:bg-red-50 transition"
                                                        title="Hapus dari keranjang">
                                                    <svg class="w-4 h-4 me-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                    <span>Hapus</span>
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="p-4 bg-slate-50 border-t border-slate-100 flex items-center justify-between">
                                    <span class="text-[11px] text-slate-500">Jumlah minimal 1 unit per produk.</span>
                                    <button type="submit" class="px-4 py-2 rounded-lg text-xs font-bold text-white bg-navy hover:bg-navy-700 transition">
                                        Perbarui Jumlah
                                    </button>
                                </div>
                            </form>

                            @foreach ($cartItems as $item)
                                <form id="delete-item-{{ $item['product']->id }}" method="POST" action="{{ route('rfq.cart.remove', $item['product']->id) }}" class="hidden">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            @endforeach
                        </div>
                    </div>

                    <!-- Ringkasan & Tombol Ajukan Penawaran -->
                    <div class="lg:col-span-4">
                        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm sticky top-24 space-y-5">
                            <h2 class="font-extrabold text-base text-navy pb-3 border-b border-slate-100">
                                Ringkasan Permintaan
                            </h2>

                            <div class="space-y-3 text-xs text-slate-600">
                                <div class="flex justify-between">
                                    <span>Total Jenis Barang:</span>
                                    <strong class="text-navy text-sm">{{ count($cartItems) }} Item</strong>
                                </div>
                                <div class="flex justify-between">
                                    <span>Total Unit Kebutuhan:</span>
                                    <strong class="text-navy text-sm">{{ array_sum(array_column($cartItems, 'quantity')) }} Unit</strong>
                                </div>
                                <div class="p-3 rounded-lg bg-navy-50 text-navy border border-navy-100 text-[11px] leading-relaxed">
                                    <strong>Informasi Harga:</strong> Estimasi penawaran harga resmi, ketersediaan unit final, serta ongkos kirim akan dicantumkan secara detail pada dokumen Surat Penawaran Harga (SPH).
                                </div>
                            </div>

                            <div class="pt-4 border-t border-slate-100 space-y-3">
                                <a href="{{ route('rfq.cart.proceed') }}"
                                   class="w-full inline-flex items-center justify-center px-6 py-3.5 rounded-lg text-sm font-bold text-white bg-accent hover:bg-accent-600 transition shadow-md shadow-accent/20">
                                    Ajukan Penawaran &rarr;
                                </a>

                                @guest
                                    <p class="text-[11px] text-slate-500 text-center leading-relaxed">
                                        Anda belum masuk. Klik <strong>Ajukan Penawaran</strong> untuk masuk atau daftar akun terlebih dahulu — isi keranjang Anda tetap tersimpan.
                                    </p>
                                @endguest

                                <a href="{{ route('katalog.index') }}"
                                   class="w-full inline-flex items-center justify-center px-4 py-2.5 rounded-lg text-xs font-bold text-navy bg-slate-100 hover:bg-slate-200 transition">
                                    Tambah Produk Lain
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
