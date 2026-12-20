<x-guest-layout>
    {{-- Status sesi (misal: setelah reset password) --}}
    <x-auth-session-status class="mb-4" :status="session('status')" />

    {{-- Pesan info ketika diarahkan dari Keranjang RFQ --}}
    @if (session('info'))
        <div class="mb-4 p-3 rounded-lg bg-navy-50 border border-navy-200 text-navy text-xs leading-relaxed">
            {{ session('info') }}
        </div>
    @elseif (session('url.intended') === route('rfq.cart'))
        <div class="mb-4 p-3 rounded-lg bg-navy-50 border border-navy-200 text-navy text-xs leading-relaxed">
            Silakan masuk atau daftar akun terlebih dahulu. Setelah berhasil, Anda akan kembali ke Keranjang RFQ tanpa kehilangan isinya.
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        {{-- Email --}}
        <div>
            <x-input-label for="email" value="Alamat Email" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email"
                          :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        {{-- Kata Sandi --}}
        <div class="mt-4">
            <x-input-label for="password" value="Kata Sandi" />
            <x-text-input id="password" class="block mt-1 w-full" type="password"
                          name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        {{-- Ingat Saya --}}
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox"
                       class="rounded border-slate-300 text-navy shadow-sm focus:ring-accent"
                       name="remember">
                <span class="ms-2 text-sm text-slate-600">Ingat saya</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-slate-600 hover:text-navy rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-accent"
                   href="{{ route('password.request') }}">
                    Lupa kata sandi?
                </a>
            @endif

            <x-primary-button class="ms-3">
                Masuk
            </x-primary-button>
        </div>

        <div class="mt-4 text-center text-sm text-slate-600">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-semibold text-navy underline hover:text-accent">Daftar di sini</a>
        </div>
    </form>
</x-guest-layout>
