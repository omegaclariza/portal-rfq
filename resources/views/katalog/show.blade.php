<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-2 text-xs text-slate-500">
            <a href="{{ route('katalog.index') }}" class="hover:text-navy">Katalog</a>
            <span>&rsaquo;</span>
            <a href="{{ route('katalog.index', ['kategori' => $product->category->slug]) }}" class="hover:text-navy">
                {{ $product->category->name }}
            </a>
            <span>&rsaquo;</span>
            <span class="font-bold text-navy truncate">{{ $product->name }}</span>
        </div>
    </x-slot>

    <div class="py-10 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                    <a href="{{ route('rfq.cart') }}" class="font-bold underline hover:text-emerald-900 text-xs">Buka Keranjang RFQ &rarr;</a>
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

            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm grid grid-cols-1 lg:grid-cols-12 gap-0 mb-12">
                <!-- Kolom Kiri: Visual Placeholder SVG Kategori -->
                <div class="lg:col-span-5 min-h-[300px] lg:min-h-[420px]">
                    <x-product-placeholder :category="$product->category" class="w-full h-full min-h-[320px]" />
                </div>

                <!-- Kolom Kanan: Rincian Teknis & Formulir RFQ -->
                <div class="lg:col-span-7 p-6 sm:p-8 md:p-10 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold uppercase tracking-wider text-accent">
                                {{ $product->category->name }}
                            </span>
                            <span class="px-2.5 py-0.5 rounded-full font-bold text-xs {{ $product->stock_status === 'tersedia' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-700' }}">
                                {{ $product->stock_status === 'tersedia' ? 'Stok Tersedia' : 'Stok Habis' }}
                            </span>
                        </div>

                        <h1 class="text-2xl sm:text-3xl font-extrabold text-navy mt-2">
                            {{ $product->name }}
                        </h1>
                        <p class="text-xs font-mono text-slate-400 mt-1">Kode SKU: {{ $product->sku }}</p>

                        <div class="mt-6 pt-6 border-t border-slate-100">
                            <h2 class="text-sm font-bold text-navy uppercase tracking-wider">Spesifikasi & Deskripsi Produk</h2>
                            <p class="mt-3 text-sm text-slate-600 leading-relaxed">
                                {{ $product->description }}
                            </p>
                        </div>
                    </div>

                    <!-- Formulir Tambah ke Keranjang RFQ -->
                    <div class="mt-8 pt-6 border-t border-slate-100">
                        @if ($product->stock_status === 'tersedia')
                            <form method="POST" action="{{ route('rfq.cart.add') }}" class="space-y-4">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">

                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                    <div>
                                        <label class="block text-xs font-bold text-navy uppercase mb-1">Jumlah Unit</label>
                                        <input type="number" name="quantity" value="1" min="1"
                                               class="w-full border-slate-300 rounded-lg text-sm focus:ring-accent focus:border-accent">
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label class="block text-xs font-bold text-navy uppercase mb-1">Catatan Tambahan (Opsional)</label>
                                        <input type="text" name="note" placeholder="Contoh: sertifikat kalibrasi, aksesoris tambahan..."
                                               class="w-full border-slate-300 rounded-lg text-sm focus:ring-accent focus:border-accent">
                                    </div>
                                </div>

                                <div class="flex flex-col sm:flex-row gap-3 pt-2">
                                    <button type="submit"
                                            class="flex-1 inline-flex items-center justify-center px-6 py-3 rounded-lg text-sm font-bold text-white bg-navy hover:bg-navy-700 transition shadow-sm">
                                        <svg class="w-4 h-4 me-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                        </svg>
                                        Tambah ke Keranjang RFQ
                                    </button>
                                    <a href="{{ route('rfq.cart') }}"
                                       class="inline-flex items-center justify-center px-6 py-3 rounded-lg text-sm font-bold text-white bg-accent hover:bg-accent-600 transition shadow-sm">
                                        Ajukan Penawaran
                                    </a>
                                </div>
                            </form>
                        @else
                            <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs">
                                <strong>Pemberitahuan Stok:</strong> Produk ini saat ini sedang habis persediaan. Silakan hubungi tim sales kami untuk kepastian jadwal pengadaan atau indent unit.
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Produk Terkait (Grid 3-4 Kolom) -->
            @if ($relatedProducts->isNotEmpty())
                <div class="mt-12">
                    <h3 class="text-xl font-bold text-navy mb-6">Produk Terkait dalam Kategori yang Sama</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                        @foreach ($relatedProducts as $rel)
                            <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col justify-between">
                                <div>
                                    <div class="h-36 w-full">
                                        <x-product-placeholder :category="$rel->category" class="w-full h-full" />
                                    </div>
                                    <div class="p-4">
                                        <div class="flex items-center justify-between text-xs mb-1">
                                            <span class="font-bold text-accent text-[10px] uppercase">{{ $rel->category->name }}</span>
                                            <span class="px-2 py-0.5 rounded-full font-bold text-[9px] {{ $rel->stock_status === 'tersedia' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-700' }}">
                                                {{ $rel->stock_status === 'tersedia' ? 'Tersedia' : 'Habis' }}
                                            </span>
                                        </div>
                                        <a href="{{ route('katalog.show', $rel->sku) }}" class="block">
                                            <h4 class="font-bold text-sm text-navy hover:text-accent transition line-clamp-1">{{ $rel->name }}</h4>
                                        </a>
                                        <p class="text-[11px] font-mono text-slate-400 mt-0.5">SKU: {{ $rel->sku }}</p>
                                    </div>
                                </div>
                                <div class="p-4 pt-0">
                                    <a href="{{ route('katalog.show', $rel->sku) }}" class="w-full inline-flex items-center justify-center px-3 py-1.5 rounded-lg text-xs font-bold text-navy bg-slate-100 hover:bg-navy hover:text-white transition">
                                        Detail Produk &rarr;
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
