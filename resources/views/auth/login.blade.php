<x-guest-layout>
    <div class="sm:mx-auto sm:w-full sm:max-w-md text-center mb-6">
        <!-- Logo Pemkot Surabaya dan Dispusip -->
        <div class="flex items-center justify-center gap-3 mb-4">
            <a href="/" class="group transition-transform duration-300 hover:scale-105 inline-block focus:outline-none" title="Pemerintah Kota Surabaya">
                <img src="{{ \App\Support\PortalAssets::imageUrl('logo-pemkot') ?? asset('images/logos/surabaya.png') }}" alt="Logo Pemkot Surabaya"
                    class="h-14 w-auto object-contain drop-shadow-2xs transition-all"
                    style="aspect-ratio: 960/1234; height: 56px; width: auto; max-height: 60px; object-fit: contain;">
            </a>
            <div class="h-8 w-px bg-slate-200"></div>
            <a href="/" class="group transition-transform duration-300 hover:scale-105 inline-block focus:outline-none" title="Dinas Perpustakaan dan Kearsipan Kota Surabaya">
                <img src="{{ \App\Support\PortalAssets::imageUrl('logo-instansi') ?? asset('images/logos/dispusip.png') }}" alt="Logo Dispusip Surabaya"
                    class="h-14 w-auto object-contain drop-shadow-2xs transition-all"
                    style="height: 56px; width: auto; max-height: 60px; object-fit: contain;">
            </a>
        </div>

        <!-- Header Text -->
        <h2 class="text-2xl font-black text-slate-900 tracking-tight">
            {{ \App\Support\SiteIdentity::name('Portal Magang Dispusip') }}
        </h2>
        <p class="text-xs font-bold uppercase tracking-wider text-blue-700 mt-1">
            Dinas Perpustakaan dan Kearsipan Kota Surabaya
        </p>
        <p class="text-xs text-slate-500 mt-1">
            Silakan masuk untuk mengakses panel kendali dan layanan magang
        </p>
    </div>

    <div class="bg-white py-7 px-5 sm:py-8 sm:px-9 shadow-xl shadow-slate-200/60 rounded-3xl border border-slate-200/80">
        <!-- Session Status -->
        <x-auth-session-status class="mb-4 rounded-xl bg-emerald-50 border border-emerald-200 px-3.5 py-2.5 text-emerald-800" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <!-- Email Address -->
            <div>
                <x-input-label for="email" value="{{ __('Email Resmi / Akun') }}"
                    class="font-bold text-slate-700 text-xs uppercase tracking-wider" />
                <input id="email"
                    class="block mt-1.5 w-full min-h-[44px] rounded-xl bg-white border-slate-300 text-slate-900 placeholder:text-slate-400 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20 text-sm shadow-2xs py-2.5 px-3.5 transition"
                    type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                    placeholder="nama@surabaya.go.id / email akun" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div>
                <div class="flex items-center justify-between gap-2">
                    <x-input-label for="password" value="{{ __('Kata Sandi') }}"
                        class="font-bold text-slate-700 text-xs uppercase tracking-wider" />
                    @if (Route::has('password.request'))
                        <a class="inline-flex items-center min-h-[44px] sm:min-h-[28px] px-1 -mr-1 text-xs text-blue-600 hover:text-blue-800 font-semibold transition"
                            href="{{ route('password.request') }}">
                            {{ __('Lupa password?') }}
                        </a>
                    @endif
                </div>

                <div class="relative mt-1" x-data="{ show: false }">
                    <input id="password"
                        class="block w-full min-h-[44px] rounded-xl bg-white border-slate-300 text-slate-900 placeholder:text-slate-400 focus:border-blue-600 focus:ring-2 focus:ring-blue-500/20 text-sm shadow-2xs py-2.5 pl-3.5 pr-11 transition"
                        :type="show ? 'text' : 'password'"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="••••••••" />
                    <button type="button"
                        @click="show = !show"
                        class="absolute inset-y-0 right-0 w-11 flex items-center justify-center text-slate-500 hover:text-slate-700 focus:outline-none transition cursor-pointer"
                        :aria-label="show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                        :title="show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                        tabindex="-1">
                        <svg x-show="!show" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg x-show="show" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                        </svg>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>
            <!-- Remember Me Block -->
            <div class="flex items-center mt-2">
                <label for="remember_me" class="inline-flex items-center min-h-[44px] sm:min-h-[38px] cursor-pointer select-none">
                    <input id="remember_me" type="checkbox" name="remember"
                        class="w-4 h-4 text-blue-600 bg-white border-slate-300 rounded focus:ring-blue-500 focus:ring-2 transition cursor-pointer">
                    <span class="ms-2.5 text-xs sm:text-sm text-slate-600 font-medium">
                        Ingat saya di perangkat ini
                    </span>
                </label>
            </div>

            <!-- Submit Button -->
            <div class="pt-1">
                <button type="submit"
                    class="w-full min-h-[46px] sm:min-h-[44px] flex items-center justify-center py-3 px-4 border border-transparent rounded-xl shadow-md shadow-blue-600/20 text-xs sm:text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 active:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out uppercase tracking-wider cursor-pointer">
                    {{ __('Masuk ke Portal') }}
                </button>
            </div>
        </form>

        @if (Route::has('register'))
            <div class="mt-6 pt-5 border-t border-slate-100 text-center">
                <p class="text-xs sm:text-sm text-slate-600">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-bold text-blue-600 hover:text-blue-800 ml-1">
                        Daftar sekarang
                    </a>
                </p>
            </div>
        @endif
    </div>

    <!-- Footer Tagline -->
    <p class="text-center text-xs text-slate-500 mt-6">
        &copy; {{ date('Y') }} Dinas Perpustakaan dan Kearsipan Kota Surabaya. Hak Cipta Dilindungi.
    </p>
</x-guest-layout>