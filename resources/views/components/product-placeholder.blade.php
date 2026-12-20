@props(['category' => null, 'class' => 'w-full h-full', 'compact' => false])

@php
    $slug = is_object($category) ? ($category->slug ?? '') : ($category ?? '');
@endphp

<div class="{{ $class }} relative overflow-hidden flex flex-col items-center justify-center {{ $compact ? 'p-2' : 'p-6' }} select-none"
    @if(str_contains($slug, 'survei'))
        style="background: linear-gradient(135deg, #0B2545 0%, #173f6b 50%, #133E6D 100%);"
    @elseif(str_contains($slug, 'uji'))
        style="background: linear-gradient(135deg, #7C2D12 0%, #9A3412 50%, #C2410C 100%);"
    @elseif(str_contains($slug, 'k3'))
        style="background: linear-gradient(135deg, #78350F 0%, #B45309 50%, #D97706 100%);"
    @else
        style="background: linear-gradient(135deg, #064E3B 0%, #047857 50%, #059669 100%);"
    @endif
>
    <!-- Background Grid / Topo Pattern Overlay -->
    <svg class="absolute inset-0 w-full h-full opacity-10 pointer-events-none" xmlns="http://www.w3.org/2000/svg" width="100%" height="100%">
        <defs>
            <pattern id="grid-{{ $slug }}-{{ $compact ? 'sm' : 'lg' }}" width="24" height="24" patternUnits="userSpaceOnUse">
                <path d="M 24 0 L 0 0 0 24" fill="none" stroke="#FFFFFF" stroke-width="0.8" />
            </pattern>
        </defs>
        <rect width="100%" height="100%" fill="url(#grid-{{ $slug }}-{{ $compact ? 'sm' : 'lg' }})" />
    </svg>

    <!-- Specific Category Icon -->
    <div class="relative z-10 flex flex-col items-center text-center">
        @if(str_contains($slug, 'survei'))
            {{-- Ikon Alat Survei: Theodolite / Optic --}}
            <div class="{{ $compact ? 'w-9 h-9 rounded-lg' : 'w-16 h-16 rounded-2xl mb-2' }} bg-white/10 backdrop-blur border border-white/20 flex items-center justify-center text-white shadow-inner">
                <svg class="{{ $compact ? 'w-5 h-5' : 'w-9 h-9' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="7" stroke-width="1.8" />
                    <circle cx="12" cy="12" r="3" stroke-width="1.8" />
                    <line x1="12" y1="2" x2="12" y2="5" stroke-width="2" stroke-linecap="round" />
                    <line x1="12" y1="19" x2="12" y2="22" stroke-width="2" stroke-linecap="round" />
                    <line x1="2" y1="12" x2="5" y2="12" stroke-width="2" stroke-linecap="round" />
                    <line x1="19" y1="12" x2="22" y2="12" stroke-width="2" stroke-linecap="round" />
                    <path d="M7 21l3-6m7 6l-3-6" stroke-width="1.8" stroke-linecap="round" />
                </svg>
            </div>
            @unless($compact)
                <span class="text-[11px] font-bold uppercase tracking-wider text-cyan-200/90">Alat Survei</span>
            @endunless

        @elseif(str_contains($slug, 'uji'))
            {{-- Ikon Alat Uji Konstruksi --}}
            <div class="{{ $compact ? 'w-9 h-9 rounded-lg' : 'w-16 h-16 rounded-2xl mb-2' }} bg-white/10 backdrop-blur border border-white/20 flex items-center justify-center text-white shadow-inner">
                <svg class="{{ $compact ? 'w-5 h-5' : 'w-9 h-9' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 11v6m-3-3h6" />
                </svg>
            </div>
            @unless($compact)
                <span class="text-[11px] font-bold uppercase tracking-wider text-amber-200/90">Uji Konstruksi</span>
            @endunless

        @elseif(str_contains($slug, 'k3'))
            {{-- Ikon Perlengkapan K3 --}}
            <div class="{{ $compact ? 'w-9 h-9 rounded-lg' : 'w-16 h-16 rounded-2xl mb-2' }} bg-white/10 backdrop-blur border border-white/20 flex items-center justify-center text-white shadow-inner">
                <svg class="{{ $compact ? 'w-5 h-5' : 'w-9 h-9' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
            </div>
            @unless($compact)
                <span class="text-[11px] font-bold uppercase tracking-wider text-yellow-200/90">Perlengkapan K3</span>
            @endunless

        @else
            {{-- Ikon Alat Bantu Lapangan --}}
            <div class="{{ $compact ? 'w-9 h-9 rounded-lg' : 'w-16 h-16 rounded-2xl mb-2' }} bg-white/10 backdrop-blur border border-white/20 flex items-center justify-center text-white shadow-inner">
                <svg class="{{ $compact ? 'w-5 h-5' : 'w-9 h-9' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7" />
                </svg>
            </div>
            @unless($compact)
                <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-200/90">Bantu Lapangan</span>
            @endunless
        @endif
    </div>
</div>
