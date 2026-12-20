<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center space-x-2 text-xs text-slate-500">
            <a href="{{ route('katalog.index') }}" class="hover:text-navy">Katalog</a>
            <span>&rsaquo;</span>
            <a href="{{ route('rfq.cart') }}" class="hover:text-navy">Keranjang RFQ</a>
            <span>&rsaquo;</span>
            <span class="font-bold text-navy">Formulir Pengajuan Penawaran</span>
        </div>
    </x-slot>

    <div class="py-10 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-8">
                <h1 class="text-2xl sm:text-3xl font-extrabold text-navy">
                    Formulir Pengajuan Penawaran Harga Resmi
                </h1>
                <p class="text-xs sm:text-sm text-slate-600 mt-1">
                    Pastikan nama perusahaan dan alamat tujuan pengiriman proyek telah sesuai untuk penerbitan dokumen Surat Penawaran Harga (SPH).
                </p>
            </div>

            <form method="POST" action="{{ route('rfq.store') }}">
                @csrf
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                    <!-- Kolom Kiri: Formulir Data Perusahaan & Lokasi Proyek -->
                    <div class="lg:col-span-7 space-y-6">
                        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-5">
                            <h2 class="text-base font-bold text-navy pb-3 border-b border-slate-100 flex items-center space-x-2">
                                <svg class="w-5 h-5 text-accent" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                                <span>Informasi Perusahaan Pemohon</span>
                            </h2>

                            <div>
                                <label for="company_name" class="block text-xs font-bold text-navy uppercase mb-1">
                                    Nama Perusahaan / Kontraktor / Konsultan <span class="text-red-500">*</span>
                                </label>
                                <input type="text" id="company_name" name="company_name"
                                       value="{{ old('company_name', $user->company_name) }}" required
                                       class="w-full border-slate-300 rounded-lg text-sm focus:ring-accent focus:border-accent">
                                @error('company_name')
                                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Nama Kontak PIC</label>
                                    <input type="text" value="{{ $user->name }}" disabled
                                           class="w-full border-slate-200 bg-slate-50 rounded-lg text-sm text-slate-500">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Nomor Telepon / WhatsApp</label>
                                    <input type="text" value="{{ $user->phone }}" disabled
                                           class="w-full border-slate-200 bg-slate-50 rounded-lg text-sm text-slate-500">
                                </div>
                            </div>

                            <div>
                                <label for="shipping_address" class="block text-xs font-bold text-navy uppercase mb-1">
                                    Alamat Pengiriman / Lokasi Proyek Lapangan <span class="text-red-500">*</span>
                                </label>
                                <textarea id="shipping_address" name="shipping_address" rows="3" required
                                          placeholder="Tuliskan alamat lengkap kantor cabang atau basecamp proyek tujuan pengiriman..."
                                          class="w-full border-slate-300 rounded-lg text-sm focus:ring-accent focus:border-accent">{{ old('shipping_address') }}</textarea>
                                @error('shipping_address')
                                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="notes" class="block text-xs font-bold text-navy uppercase mb-1">
                                    Catatan / Permintaan Khusus Dokumen Penawaran
                                </label>
                                <textarea id="notes" name="notes" rows="3"
                                          placeholder="Contoh: butuh sertifikat kalibrasi terakreditasi, masa penawaran minimal 30 hari kalender, termin pembayaran..."
                                          class="w-full border-slate-300 rounded-lg text-sm focus:ring-accent focus:border-accent">{{ old('notes') }}</textarea>
                                @error('notes')
                                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Rincian Daftar Item Permintaan & Tombol Submit -->
                    <div class="lg:col-span-5 space-y-6">
                        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm space-y-5">
                            <h2 class="text-base font-bold text-navy pb-3 border-b border-slate-100 flex items-center justify-between">
                                <span>Rincian Item Kebutuhan</span>
                                <span class="text-xs font-semibold text-slate-500">{{ count($cartItems) }} Item</span>
                            </h2>

                            <div class="space-y-3 max-h-80 overflow-y-auto pe-1 divide-y divide-slate-100">
                                @foreach ($cartItems as $item)
                                    @php $p = $item['product']; @endphp
                                    <div class="pt-3 first:pt-0 flex items-start space-x-3">
                                        <div class="w-12 h-12 rounded-lg overflow-hidden shrink-0 border border-slate-200">
                                            <x-product-placeholder :category="$p->category" :compact="true" class="w-full h-full" />
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <h4 class="text-xs font-bold text-navy truncate">{{ $p->name }}</h4>
                                            <p class="text-[11px] font-mono text-slate-400">SKU: {{ $p->sku }}</p>
                                            <div class="flex items-center justify-between mt-1 text-xs">
                                                <span class="px-2 py-0.5 rounded-full text-[9px] font-bold {{ $p->stock_status === 'tersedia' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-700' }}">
                                                    {{ $p->stock_status === 'tersedia' ? 'Tersedia' : 'Habis' }}
                                                </span>
                                                <span class="font-extrabold text-navy">{{ $item['quantity'] }} Unit</span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="pt-4 border-t border-slate-100 space-y-3">
                                <div class="p-3 rounded-lg bg-slate-50 text-slate-600 text-[11px] leading-relaxed border border-slate-200">
                                    Dengan menekan tombol di bawah, permohonan penawaran harga Anda akan tercatat di sistem kami dan diteruskan ke tim sales untuk penyusunan SPH resmi.
                                </div>

                                <button type="submit"
                                        class="w-full inline-flex items-center justify-center px-6 py-3.5 rounded-lg text-sm font-bold text-white bg-accent hover:bg-accent-600 transition shadow-md shadow-accent/20">
                                    Ajukan Penawaran
                                </button>

                                <a href="{{ route('rfq.cart') }}"
                                   class="w-full inline-flex items-center justify-center px-4 py-2 text-xs font-bold text-slate-600 hover:text-navy transition">
                                    &larr; Kembali ke Keranjang
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>
