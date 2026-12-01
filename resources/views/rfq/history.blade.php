<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="font-extrabold text-2xl text-navy leading-tight">
                    Riwayat Permintaan Penawaran (RFQ)
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Daftar seluruh permohonan harga dan status penerbitan Surat Penawaran Harga (SPH) resmi Anda.
                </p>
            </div>

            <a href="{{ route('katalog.index') }}" class="inline-flex items-center px-4 py-2 rounded-lg text-xs font-bold text-white bg-navy hover:bg-navy-700 transition">
                + Buat Penawaran Baru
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

            @if ($quotations->isEmpty())
                <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center text-slate-500 shadow-sm max-w-xl mx-auto">
                    <div class="w-16 h-16 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-navy">Belum Ada Riwayat Penawaran</h3>
                    <p class="text-xs text-slate-500 mt-1">Anda belum pernah mengajukan permintaan penawaran harga.</p>
                    <a href="{{ route('katalog.index') }}" class="mt-5 inline-flex items-center px-5 py-2.5 rounded-lg text-xs font-bold text-white bg-navy hover:bg-navy-700 transition">
                        Buka Katalog Produk &rarr;
                    </a>
                </div>
            @else
                <div class="space-y-6">
                    @foreach ($quotations as $rfq)
                        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm hover:border-slate-300 transition">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-slate-100 gap-3">
                                <div>
                                    <div class="flex items-center space-x-3">
                                        <h3 class="text-base font-extrabold text-navy font-mono">{{ $rfq->rfq_number }}</h3>
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold
                                            @if($rfq->status === 'menunggu') bg-amber-100 text-amber-800
                                            @elseif($rfq->status === 'diproses') bg-blue-100 text-blue-800
                                            @elseif($rfq->status === 'ditawarkan') bg-purple-100 text-purple-800
                                            @elseif($rfq->status === 'disetujui') bg-emerald-100 text-emerald-800
                                            @else bg-red-100 text-red-800 @endif">
                                            Status: {{ ucfirst($rfq->status) }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-0.5">Diajukan pada {{ $rfq->created_at->translatedFormat('d F Y, H:i') }} WIB</p>
                                </div>

                                <div class="text-start sm:text-end">
                                    <span class="block text-xs text-slate-500">Perusahaan Pemohon:</span>
                                    <span class="font-bold text-sm text-navy">{{ $rfq->company_name }}</span>
                                </div>
                            </div>

                            <!-- Rincian Produk yang Diajukan -->
                            <div class="py-4">
                                <h4 class="text-xs font-bold text-navy uppercase tracking-wider mb-3">Item yang Diajukan:</h4>
                                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                                    @foreach ($rfq->items as $item)
                                        <div class="p-3 rounded-lg bg-slate-50 border border-slate-100 flex items-center justify-between">
                                            <div class="min-w-0 me-2">
                                                <p class="text-xs font-bold text-navy truncate">{{ $item->product->name ?? 'Produk' }}</p>
                                                <p class="text-[10px] font-mono text-slate-400">SKU: {{ $item->product->sku ?? '-' }}</p>
                                            </div>
                                            <span class="font-extrabold text-xs text-navy shrink-0">{{ $item->quantity }} Unit</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-start sm:items-center justify-between text-xs text-slate-500 gap-2">
                                <div>
                                    <span class="font-medium text-slate-700">Tujuan Pengiriman:</span> {{ Str::limit($rfq->shipping_address, 80) }}
                                </div>

                                @if ($rfq->sph_number)
                                    <div class="flex items-center space-x-2 text-navy font-bold">
                                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <span>No. SPH: {{ $rfq->sph_number }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach

                    <div class="mt-6">
                        {{ $quotations->links() }}
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
