<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="font-extrabold text-2xl text-navy leading-tight">
                    Katalog Alat Survei & Perlengkapan Proyek
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Pilih produk yang dibutuhkan dan tambahkan ke Keranjang RFQ untuk meminta penawaran harga resmi.
                </p>
            </div>

            <div class="flex items-center space-x-3">
                <a href="{{ route('rfq.cart') }}" class="inline-flex items-center px-4 py-2 rounded-lg text-sm font-semibold text-white bg-accent hover:bg-accent-600 shadow-sm transition">
                    <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <span>Keranjang RFQ ({{ count(session('rfq_cart', [])) }})</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-10 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Pesan Notifikasi Sukses / Peringatan --}}
            @if (session('success'))
                <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                    <a href="{{ route('rfq.cart') }}" class="font-bold underline hover:text-emerald-900 text-xs">Lihat Keranjang &rarr;</a>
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

            <div class="bg-white rounded-2xl border border-slate-200 p-6 mb-8 shadow-sm">
                {{-- Form Filter Kategori, Status Stok & Pencarian --}}
                <form method="GET" action="{{ route('katalog.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                    <div class="md:col-span-3">
                        <label for="filter-kategori" class="block text-xs font-bold text-navy uppercase mb-1">Filter Kategori</label>
                        <select id="filter-kategori" name="kategori" onchange="this.form.submit()" class="w-full border-slate-300 rounded-lg text-sm focus:ring-accent focus:border-accent">
                            <option value="">Semua Kategori ({{ $categories->sum('products_count') }})</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->slug }}" {{ request('kategori') === $cat->slug ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="md:col-span-2">
                        <label for="filter-stok" class="block text-xs font-bold text-navy uppercase mb-1">Status Stok</label>
                        <select id="filter-stok" name="stok" onchange="this.form.submit()" class="w-full border-slate-300 rounded-lg text-sm focus:ring-accent focus:border-accent">
                            <option value="">Semua Status</option>
                            <option value="tersedia" {{ request('stok') === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                            <option value="habis" {{ request('stok') === 'habis' ? 'selected' : '' }}>Habis</option>
                        </select>
                    </div>

                    <div class="md:col-span-5">
                        <label for="filter-cari" class="block text-xs font-bold text-navy uppercase mb-1">Pencarian Produk / SKU</label>
                        <div class="relative">
                            <input id="filter-cari" type="text" name="cari" value="{{ request('cari') }}"
                                   placeholder="Ketik nama alat, spesifikasi, atau kode SKU..."
                                   class="w-full border-slate-300 rounded-lg text-sm pe-10 focus:ring-accent focus:border-accent">
                            <button type="submit" class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-400 hover:text-navy" aria-label="Cari produk">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="md:col-span-2 flex items-end gap-2">
                        <button type="submit" class="w-full py-2.5 px-4 bg-navy hover:bg-navy-700 text-white rounded-lg text-sm font-bold transition">
                            Cari
                        </button>
                        @if (request()->hasAny(['kategori', 'stok', 'cari']) && (request()->filled('kategori') || request()->filled('stok') || request()->filled('cari')))
                            <a href="{{ route('katalog.index') }}" class="py-2.5 px-3 border border-slate-300 text-slate-600 hover:bg-slate-100 rounded-lg text-sm flex items-center justify-center transition" title="Reset filter">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Grid Produk (3-4 Kolom) --}}
            @if ($products->isEmpty())
                <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center text-slate-500 shadow-sm">
                    <svg class="w-12 h-12 mx-auto text-slate-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <h3 class="text-base font-bold text-navy">Produk Tidak Ditemukan</h3>
                    <p class="text-xs text-slate-500 mt-1">Coba gunakan kata kunci pencarian lain atau pilih kategori yang berbeda.</p>
                    <a href="{{ route('katalog.index') }}" class="inline-block mt-4 text-xs font-bold text-accent hover:underline">
                        Lihat Seluruh Produk &rarr;
                    </a>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach ($products as $product)
                        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col justify-between">
                            <div>
                                <!-- Placeholder Gambar Berbeda per Kategori -->
                                <div class="h-44 w-full">
                                    <x-product-placeholder :category="$product->category" class="w-full h-full" />
                                </div>

                                <div class="p-5">
                                    <div class="flex items-center justify-between text-xs mb-1">
                                        <span class="font-bold text-accent uppercase tracking-wider text-[11px]">
                                            {{ $product->category->name }}
                                        </span>
                                        <span class="px-2 py-0.5 rounded-full font-bold text-[10px] {{ $product->stock_status === 'tersedia' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-700' }}">
                                            {{ $product->stock_status === 'tersedia' ? 'Tersedia' : 'Habis' }}
                                        </span>
                                    </div>

                                    <a href="{{ route('katalog.show', $product->sku) }}" class="block">
                                        <h3 class="text-base font-bold text-navy hover:text-accent transition line-clamp-1">
                                            {{ $product->name }}
                                        </h3>
                                    </a>

                                    <p class="text-xs font-mono text-slate-400 mt-0.5">SKU: {{ $product->sku }}</p>

                                    <p class="text-xs text-slate-600 mt-3 line-clamp-3 leading-relaxed">
                                        {{ $product->description }}
                                    </p>
                                </div>
                            </div>

                            <div class="p-5 pt-0 border-t border-slate-100 mt-4 space-y-2">
                                <div class="flex items-center justify-between">
                                    <a href="{{ route('katalog.show', $product->sku) }}" class="text-xs font-semibold text-slate-600 hover:text-navy hover:underline">
                                        Lihat Spesifikasi &rarr;
                                    </a>
                                </div>

                                <form method="POST" action="{{ route('rfq.cart.add') }}">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit"
                                            class="w-full inline-flex items-center justify-center px-4 py-2 rounded-lg text-xs font-bold text-white {{ $product->stock_status === 'tersedia' ? 'bg-navy hover:bg-navy-700 shadow-sm' : 'bg-slate-300 cursor-not-allowed' }} transition"
                                            {{ $product->stock_status === 'habis' ? 'disabled' : '' }}>
                                        <svg class="w-4 h-4 me-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                        </svg>
                                        {{ $product->stock_status === 'tersedia' ? 'Tambah ke Keranjang RFQ' : 'Stok Habis' }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $products->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
