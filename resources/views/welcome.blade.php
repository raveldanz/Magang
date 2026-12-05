<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Portal Magang Resmi - Dinas Perpustakaan dan Kearsipan Kota Surabaya</title>

        <!-- Favicon Resmi Pemerintah Kota Surabaya & Dispusip -->
        <link rel="icon" type="image/png" sizes="32x32" href="data:image/png;base64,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">
        <link rel="shortcut icon" href="data:image/png;base64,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">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=6">
        <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}?v=6">
        <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=6">
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=6">
        <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('android-chrome-192x192.png') }}?v=6">

        <!-- Fonts: Plus Jakarta Sans -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" media="print" onload="this.media='all'">

        <!-- Scripts & Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="app-readable bg-[#F5F8FC] text-slate-900 font-sans antialiased selection:bg-blue-100 selection:text-blue-700 min-h-screen lg:h-screen lg:h-[100dvh] lg:overflow-hidden flex flex-col justify-between"
          x-data="{ mobileMenuOpen: false, openQuotaModal: false }"
          @keydown.escape.window="mobileMenuOpen = false; openQuotaModal = false">

        @php
            $dispusip = \App\Models\AgencyProfile::first();
            $units = \App\Models\Unit::withCount(['applications as occupied_count_db' => function ($query) {
                $query->occupyingQuota();
            }])->where('agency_profile_id', $dispusip?->id)->get();
            $totalQuota = $units->sum('quota');
            $totalRemaining = $units->where('accepting_applications', true)->sum(fn($u) => $u->remaining_quota);

            $uSekretariat = $units->first(fn($u) => str_contains(strtolower($u->name), 'sekretariat'));
            $uPerpus = $units->first(fn($u) => str_contains(strtolower($u->name), 'pengelolaan perpustakaan') || str_contains(strtolower($u->name), 'otomasi perpustakaan'));
            $uLayananArsip = $units->first(fn($u) => str_contains(strtolower($u->name), 'layanan kearsipan') || str_contains(strtolower($u->name), 'minat baca'));
            $uPenyelamatanArsip = $units->first(fn($u) => str_contains(strtolower($u->name), 'penyelamatan kearsipan') || str_contains(strtolower($u->name), 'preservasi'));
        @endphp

        <style>
            [x-cloak] { display: none !important; }
        </style>

        <!-- Header Navigasi -->
        <header class="w-full bg-white/95 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-40 shrink-0">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-20 flex items-center justify-between">
                
                <!-- Logo & Brand Dispusip Surabaya -->
                <a href="{{ url('/') }}" class="flex items-center gap-2 sm:gap-4 min-w-0 flex-1 sm:flex-initial min-h-[44px] py-1 group" title="Portal Magang Dispusip Kota Surabaya">
                    <img src="{{ asset('images/logoPemkotSBY.png') }}" alt="Logo Pemkot Surabaya" 
                         class="h-8 sm:h-10 w-auto object-contain shrink-0"
                         style="aspect-ratio: 960/1234; height: 36px; width: auto; object-fit: contain;">
                    <div class="h-6 w-px bg-slate-200 shrink-0"></div>
                    <img src="{{ asset('images/logos/dispusip.png') }}" alt="Logo Dispusip Surabaya" 
                         class="h-8 sm:h-10 w-auto object-contain shrink-0"
                         style="height: 36px; width: auto; object-fit: contain;">
                    <div class="flex flex-col min-w-0">
                        <span class="text-xs sm:text-sm font-extrabold tracking-tight text-slate-900 leading-tight truncate">Portal Magang Dispusip</span>
                        
                        <!-- Desktop View (md ke atas) -->
                        <span class="hidden md:inline text-[10.5px] lg:text-xs font-bold text-blue-700 tracking-normal uppercase truncate">
                            Dinas Perpustakaan dan Kearsipan Kota Surabaya
                        </span>

                        <!-- Mobile View (< md) -->
                        <div class="md:hidden">
                            <span x-show="!mobileMenuOpen" class="text-[10px] font-bold text-blue-700 tracking-tight uppercase truncate block">
                                Dinas Perpustakaan dan Kearsipan Kota Surabaya
                            </span>
                            <div x-show="mobileMenuOpen" x-cloak class="flex flex-col leading-tight">
                                <span class="text-[9.5px] font-bold text-blue-700 tracking-tight uppercase">Dinas Perpustakaan dan Kearsipan</span>
                                <span class="text-[9px] font-extrabold text-blue-600 tracking-tight uppercase">Kota Surabaya</span>
                            </div>
                        </div>
                    </div>
                </a>

                <!-- Desktop Actions -->
                <div class="hidden md:flex items-center gap-2 sm:gap-3">
                    <a href="{{ route('public.projects.index') }}" 
                       class="inline-flex items-center gap-1.5 px-3 py-2 text-xs sm:text-sm font-bold text-slate-700 hover:text-blue-600 transition rounded-xl hover:bg-slate-50">
                        <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        <span>Proyek Dinas</span>
                    </a>

                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 active:scale-95 text-white text-xs font-bold uppercase tracking-wider rounded-xl shadow-xs transition">
                            <span>Dashboard</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline-flex">
                            @csrf
                            <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-rose-50 hover:bg-rose-100 text-rose-600 hover:text-rose-700 text-xs font-bold uppercase tracking-wider rounded-xl border border-rose-200/80 transition active:scale-95 cursor-pointer shadow-2xs" title="Keluar Akun">
                                <svg class="w-3.5 h-3.5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                <span>Keluar Akun</span>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold uppercase tracking-wider rounded-xl transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-600 hover:bg-blue-700 active:scale-95 text-white text-xs font-bold uppercase tracking-wider rounded-xl shadow-xs transition">
                            <span>Daftar</span>
                        </a>
                    @endauth
                </div>

                <!-- Mobile Hamburger Button -->
                <div class="flex items-center md:hidden shrink-0 ml-2">
                    <button type="button" 
                            @click="mobileMenuOpen = !mobileMenuOpen" 
                            :aria-expanded="mobileMenuOpen.toString()"
                            class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center rounded-xl text-slate-700 hover:text-blue-600 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-blue-500/30 transition-all border border-slate-200/80 bg-white shadow-2xs cursor-pointer"
                            aria-label="Toggle navigasi menu">
                        <svg x-show="!mobileMenuOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg x-show="mobileMenuOpen" x-cloak class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

            </div>

            <!-- Mobile Menu Dropdown Panel -->
            <div x-show="mobileMenuOpen" 
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-2 scale-98"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                 x-transition:leave-end="opacity-0 -translate-y-2 scale-98"
                 x-cloak
                 class="md:hidden border-b border-slate-200 bg-white/98 backdrop-blur-md px-4 pt-3 pb-5 shadow-xl space-y-3">
                <div class="space-y-1">
                    <a href="{{ url('/') }}" 
                       class="min-h-[44px] flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-bold text-slate-800 hover:text-blue-600 hover:bg-blue-50/70 transition">
                        <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                        <span>Beranda Utama</span>
                    </a>
                    <a href="{{ route('public.projects.index') }}" 
                       class="min-h-[44px] flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-bold text-slate-800 hover:text-blue-600 hover:bg-blue-50/70 transition">
                        <div class="flex items-center gap-3">
                            <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                            <span>Proyek Dinas</span>
                        </div>
                        <span class="px-2.5 py-0.5 text-[11px] font-bold bg-blue-100 text-blue-700 rounded-full shrink-0">Katalog</span>
                    </a>
                </div>

                <div class="h-px bg-slate-100"></div>

                <div class="space-y-2.5 pt-0.5">
                    @auth
                        <div class="px-3 py-2.5 bg-slate-50 border border-slate-200/80 rounded-xl flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <div class="w-8 h-8 rounded-lg bg-blue-600 text-white flex items-center justify-center text-xs font-bold shrink-0">
                                    {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 2)) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-slate-900 truncate">{{ Auth::user()->name }}</p>
                                    <p class="text-[11px] font-semibold text-blue-600 truncate">{{ Auth::user()->roleLabel() }}</p>
                                </div>
                            </div>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200 shrink-0">
                                Aktif
                            </span>
                        </div>

                        <a href="{{ route('dashboard') }}" class="w-full min-h-[44px] flex items-center justify-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 active:scale-98 text-white text-xs font-bold uppercase tracking-wider rounded-xl shadow-xs transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            <span>Buka Dashboard</span>
                        </a>

                        <form method="POST" action="{{ route('logout') }}" class="w-full">
                            @csrf
                            <button type="submit" class="w-full min-h-[44px] flex items-center justify-center gap-2 px-4 py-2.5 bg-rose-50 hover:bg-rose-100 active:scale-98 text-rose-600 hover:text-rose-700 text-xs font-bold uppercase tracking-wider rounded-xl border border-rose-200/80 transition cursor-pointer">
                                <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                                <span>Keluar Akun</span>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('register') }}" class="w-full min-h-[44px] flex items-center justify-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 active:scale-98 text-white text-xs font-bold uppercase tracking-wider rounded-xl shadow-xs transition">
                            <span>Daftar Akun</span>
                        </a>
                        <a href="{{ route('login') }}" class="w-full min-h-[44px] flex items-center justify-center px-4 py-2.5 bg-slate-100 hover:bg-slate-200 active:scale-98 text-slate-700 text-xs font-bold uppercase tracking-wider rounded-xl transition">
                            Masuk ke Akun
                        </a>
                    @endauth
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full flex-1 flex items-center justify-center py-4 lg:py-0">
            <div class="w-full grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-12 items-center">
                
                <!-- Kolom Kiri: Hero & Action -->
                <div class="w-full lg:col-span-7">
                    <div class="bg-white lg:bg-transparent rounded-3xl lg:rounded-none p-5 sm:p-7 lg:p-0 shadow-md shadow-slate-200/50 lg:shadow-none border border-slate-200/80 lg:border-none space-y-3 sm:space-y-4 lg:space-y-6">
                        
                        <!-- Pemicu Sisa Kuota -->
                        <div class="w-full">
                            <!-- Desktop: Badge Statis -->
                            <span class="hidden lg:inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold rounded-lg shadow-2xs">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                                <span>Sisa Kuota: {{ $totalRemaining }} Kursi</span>
                            </span>

                            <!-- Mobile: Banner Interaktif Pop-up Kuota (Full-Width) -->
                            <button type="button" 
                                    @click="openQuotaModal = true"
                                    class="w-full lg:hidden flex items-center justify-between p-3 rounded-xl bg-gradient-to-r from-emerald-50 via-teal-50/50 to-blue-50/40 border border-emerald-200/80 active:scale-[0.98] transition cursor-pointer text-left">
                                <div class="flex items-center gap-2.5 min-w-0">
                                    <span class="relative flex h-2.5 w-2.5 shrink-0">
                                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                                        <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-emerald-500"></span>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="text-xs font-extrabold text-slate-800 leading-tight">Sisa Kuota: {{ $totalRemaining }} Kursi Tersedia</p>
                                        <p class="text-[10px] text-slate-500 font-medium">Klik untuk rincian 4 bidang magang</p>
                                    </div>
                                </div>
                                <span class="text-xs font-bold text-emerald-700 bg-white px-2.5 py-1 rounded-lg border border-emerald-200 shadow-2xs shrink-0 ml-2">Lihat</span>
                            </button>
                        </div>

                        <!-- Headline Utama -->
                        <h1 class="text-2xl sm:text-3xl lg:text-[44px] xl:text-5xl font-black tracking-tight text-slate-900 leading-[1.14]">
                            Wujudkan Pengalaman Kerja Nyata di <span class="text-blue-600 inline-block">Dispusip Surabaya</span>
                        </h1>

                        <!-- Deskripsi Sistem Informasi Resmi -->
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed max-w-2xl">
                            Sistem Informasi Resmi Pelaksanaan Magang dan Praktik Kerja Lapangan (PKL) di lingkungan Dinas Perpustakaan dan Kearsipan Kota Surabaya. Bergabunglah dalam transformasi layanan otomasi perpustakaan modern, preservasi arsip digital, dan pembudayaan literasi masyarakat.
                        </p>

                        <!-- Tombol Aksi Utama -->
                        <div class="flex flex-col sm:flex-row items-center justify-start gap-3 pt-1">
                            @auth
                                <a href="{{ route('dashboard') }}" class="w-full sm:w-auto min-h-[46px] sm:min-h-[44px] px-6 py-3 bg-blue-600 hover:bg-blue-700 active:scale-95 text-white text-xs sm:text-sm font-bold uppercase tracking-wider rounded-xl shadow-md shadow-blue-500/20 transition text-center flex items-center justify-center gap-2">
                                    <span>Pindah ke Dashboard</span>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                                </a>
                            @else
                                <a href="{{ route('register') }}" class="w-full sm:w-auto min-h-[46px] sm:min-h-[44px] px-6 py-3 bg-blue-600 hover:bg-blue-700 active:scale-95 text-white text-xs sm:text-sm font-bold uppercase tracking-wider rounded-xl shadow-md shadow-blue-500/20 transition text-center flex items-center justify-center gap-2">
                                    <span>Daftar Akun Sekarang</span>
                                </a>
                                <a href="{{ route('login') }}" class="w-full sm:w-auto min-h-[46px] sm:min-h-[44px] px-5 py-3 bg-white text-slate-700 border border-slate-300 hover:bg-slate-50 text-xs sm:text-sm font-bold uppercase tracking-wider rounded-xl transition text-center flex items-center justify-center shadow-2xs">
                                    Masuk ke Akun
                                </a>
                            @endauth
                        </div>

                        <!-- Info Alamat Siola (Menyatu di Bawah Form Tanpa Membuat Kolom Baru) -->
                        <div class="pt-3 border-t border-slate-100 lg:border-slate-200/80 flex flex-col sm:flex-row sm:items-center gap-1.5 sm:gap-x-4 text-xs text-slate-500">
                            <div class="flex items-center gap-1.5 font-medium">
                                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span>Jl. Tunjungan No. 1-3 (Gedung Siola) Lantai 4, Surabaya</span>
                            </div>
                            <div class="flex items-center gap-1.5 font-medium">
                                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                <span>(031) 8707329</span>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Kolom Kanan: 4 Bidang Magang (Tampil di Desktop, Masuk Pop-up di Mobile) -->
                <div class="hidden lg:block lg:col-span-5 w-full">
                    <div class="bg-white rounded-3xl p-6 sm:p-7 shadow-xl shadow-slate-200/60 border border-slate-200/90 space-y-4">
                        
                        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                            <div>
                                <h2 class="text-sm sm:text-base font-extrabold text-slate-900 tracking-tight">Bidang Pilihan Magang</h2>
                                <p class="text-[11px] text-slate-500 font-medium">4 Bidang Kerja Aktif di Dispusip Surabaya</p>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-100 text-blue-700 whitespace-nowrap shrink-0">Terbuka MBKM & SMK</span>
                        </div>

                        <!-- 4 Unit Divisi Dispusip -->
                        <div class="space-y-2.5">
                            
                            <!-- Bidang 1: Bidang Sekretariat -->
                            <div class="p-3.5 rounded-2xl bg-slate-50/80 hover:bg-blue-50/40 border border-slate-200/70 hover:border-blue-200 transition group">
                                <div class="flex items-center justify-between gap-2">
                                    <h3 class="text-xs font-bold text-slate-900 group-hover:text-blue-700 transition">Bidang Sekretariat</h3>
                                    <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-700 bg-emerald-100/70 px-2 py-0.5 rounded-md shrink-0">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                        {{ $uSekretariat?->accepting_applications === false ? 'Pengajuan ditutup' : 'Sisa: '.($uSekretariat?->remaining_quota ?? 8).' Kuota' }}
                                    </span>
                                </div>
                                <p class="text-[11px] text-slate-500 mt-1 line-clamp-1">Administrasi umum, kepegawaian, tata persuratan, perencanaan & keuangan.</p>
                            </div>

                            <!-- Bidang 2: Bidang Pembinaan dan Pengelolaan Perpustakaan -->
                            <div class="p-3.5 rounded-2xl bg-slate-50/80 hover:bg-blue-50/40 border border-slate-200/70 hover:border-blue-200 transition group">
                                <div class="flex items-center justify-between gap-2">
                                    <h3 class="text-xs font-bold text-slate-900 group-hover:text-blue-700 transition">Pembinaan & Pengelolaan Perpustakaan</h3>
                                    <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-700 bg-emerald-100/70 px-2 py-0.5 rounded-md shrink-0">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                        {{ $uPerpus?->accepting_applications === false ? 'Pengajuan ditutup' : 'Sisa: '.($uPerpus?->remaining_quota ?? 9).' Kuota' }}
                                    </span>
                                </div>
                                <p class="text-[11px] text-slate-500 mt-1 line-clamp-1">Pengembangan perpustakaan, otomasi katalog OPAC & layanan pemustaka.</p>
                            </div>

                            <!-- Bidang 3: Bidang Pembinaan dan Layanan Kearsipan -->
                            <div class="p-3.5 rounded-2xl bg-slate-50/80 hover:bg-blue-50/40 border border-slate-200/70 hover:border-blue-200 transition group">
                                <div class="flex items-center justify-between gap-2">
                                    <h3 class="text-xs font-bold text-slate-900 group-hover:text-blue-700 transition">Pembinaan & Layanan Kearsipan</h3>
                                    <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-700 bg-emerald-100/70 px-2 py-0.5 rounded-md shrink-0">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                        {{ $uLayananArsip?->accepting_applications === false ? 'Pengajuan ditutup' : 'Sisa: '.($uLayananArsip?->remaining_quota ?? 8).' Kuota' }}
                                    </span>
                                </div>
                                <p class="text-[11px] text-slate-500 mt-1 line-clamp-1">Pembinaan kearsipan instansi, pemanfaatan arsip dinamis & statis.</p>
                            </div>

                            <!-- Bidang 4: Bidang Pengelolaan, Perlindungan, dan Penyelamatan Kearsipan -->
                            <div class="p-3.5 rounded-2xl bg-slate-50/80 hover:bg-blue-50/40 border border-slate-200/70 hover:border-blue-200 transition group">
                                <div class="flex items-center justify-between gap-2">
                                    <h3 class="text-xs font-bold text-slate-900 group-hover:text-blue-700 transition">Pengelolaan, Perlindungan & Penyelamatan Kearsipan</h3>
                                    <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-700 bg-emerald-100/70 px-2 py-0.5 rounded-md shrink-0">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                        {{ $uPenyelamatanArsip?->accepting_applications === false ? 'Pengajuan ditutup' : 'Sisa: '.($uPenyelamatanArsip?->remaining_quota ?? 8).' Kuota' }}
                                    </span>
                                </div>
                                <p class="text-[11px] text-slate-500 mt-1 line-clamp-1">Restorasi naskah kuno bersejarah, alih media digital & preservasi arsip.</p>
                            </div>

                        </div>

                        <!-- Footer Catatan -->
                        <div class="p-3 bg-blue-50/70 rounded-xl border border-blue-100 text-[11px] text-blue-900 leading-relaxed font-medium">
                            Terbuka bagi mahasiswa D3/D4/S1 semua jurusan & siswa SMK yang bermitra dengan Dinas Perpustakaan dan Kearsipan Kota Surabaya.
                        </div>

                    </div>
                </div>

            </div>
        </main>

        <!-- Footer -->
        <footer class="w-full bg-white border-t border-slate-200/80 py-3 shrink-0">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-1 text-xs text-slate-500 text-center sm:text-left">
                <p>&copy; {{ date('Y') }} Dinas Perpustakaan dan Kearsipan Kota Surabaya. Hak Cipta Dilindungi.</p>
                <p class="text-[11px] text-slate-400 font-medium">Sistem Informasi Penerimaan, Logbook, Evaluasi & Monitoring Magang Dispusip</p>
            </div>
        </footer>

        <!-- MODAL POPUP SISA KUOTA (Dipanggil saat menekan tombol kuota di mobile) -->
        <div x-show="openQuotaModal" 
             x-cloak 
             class="fixed inset-0 z-50 overflow-y-auto"
             role="dialog" aria-modal="true">
            <div class="flex min-h-screen items-center justify-center p-4 text-center">
                
                <!-- Backdrop Gelap -->
                <div x-show="openQuotaModal" 
                     x-transition:enter="ease-out duration-200" 
                     x-transition:enter-start="opacity-0" 
                     x-transition:enter-end="opacity-100" 
                     x-transition:leave="ease-in duration-150" 
                     x-transition:leave-start="opacity-100" 
                     x-transition:leave-end="opacity-0" 
                     @click="openQuotaModal = false" 
                     class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"></div>

                <!-- Kontainer Dialog Modal Pop-up Mobile -->
                <div x-show="openQuotaModal" 
                     x-transition:enter="ease-out duration-200" 
                     x-transition:enter-start="opacity-0 scale-95" 
                     x-transition:enter-end="opacity-100 scale-100" 
                     x-transition:leave="ease-in duration-150" 
                     x-transition:leave-start="opacity-100 scale-100" 
                     x-transition:leave-end="opacity-0 scale-95" 
                     class="relative w-full max-w-[calc(100vw-1.5rem)] sm:max-w-md max-h-[90vh] flex flex-col transform overflow-hidden rounded-2xl sm:rounded-3xl bg-white text-left shadow-2xl transition-all border border-slate-200 p-5 space-y-4 z-10">

                    <!-- Modal Header -->
                    <div class="flex items-center justify-between gap-2 border-b border-slate-100 pb-3 shrink-0">
                        <div class="min-w-0">
                            <h3 class="text-sm sm:text-base font-extrabold text-slate-900">Bidang Pilihan Magang</h3>
                            <p class="text-[11px] text-slate-500">4 Bidang Kerja Aktif di Dispusip Surabaya</p>
                        </div>
                        <button type="button" 
                                @click="openQuotaModal = false" 
                                aria-label="Tutup rincian kuota"
                                class="min-w-[44px] min-h-[44px] inline-flex items-center justify-center text-slate-500 hover:text-slate-700 rounded-xl hover:bg-slate-100 transition cursor-pointer shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <!-- 4 Bidang Magang Pop-up -->
                    <div class="space-y-2.5 max-h-[60vh] overflow-y-auto pr-1">
                        <!-- Bidang 1 -->
                        <div class="p-3 rounded-2xl bg-slate-50/80 border border-slate-200/80">
                            <div class="flex items-center justify-between gap-2">
                                <h4 class="text-xs font-bold text-slate-900">Bidang Sekretariat</h4>
                                <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded-md shrink-0">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                    {{ $uSekretariat?->accepting_applications === false ? 'Pengajuan ditutup' : 'Sisa: '.($uSekretariat?->remaining_quota ?? 8).' Kuota' }}
                                </span>
                            </div>
                            <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">Administrasi umum, kepegawaian, tata persuratan, perencanaan & keuangan.</p>
                        </div>

                        <!-- Bidang 2 -->
                        <div class="p-3 rounded-2xl bg-slate-50/80 border border-slate-200/80">
                            <div class="flex items-center justify-between gap-2">
                                <h4 class="text-xs font-bold text-slate-900">Pembinaan & Pengelolaan Perpustakaan</h4>
                                <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded-md shrink-0">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                    {{ $uPerpus?->accepting_applications === false ? 'Pengajuan ditutup' : 'Sisa: '.($uPerpus?->remaining_quota ?? 9).' Kuota' }}
                                </span>
                            </div>
                            <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">Pengembangan perpustakaan, otomasi katalog OPAC & layanan pemustaka.</p>
                        </div>

                        <!-- Bidang 3 -->
                        <div class="p-3 rounded-2xl bg-slate-50/80 border border-slate-200/80">
                            <div class="flex items-center justify-between gap-2">
                                <h4 class="text-xs font-bold text-slate-900">Pembinaan & Layanan Kearsipan</h4>
                                <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded-md shrink-0">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                    {{ $uLayananArsip?->accepting_applications === false ? 'Pengajuan ditutup' : 'Sisa: '.($uLayananArsip?->remaining_quota ?? 8).' Kuota' }}
                                </span>
                            </div>
                            <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">Pembinaan kearsipan instansi, pemanfaatan arsip dinamis & statis.</p>
                        </div>

                        <!-- Bidang 4 -->
                        <div class="p-3 rounded-2xl bg-slate-50/80 border border-slate-200/80">
                            <div class="flex items-center justify-between gap-2">
                                <h4 class="text-xs font-bold text-slate-900">Pengelolaan, Perlindungan & Penyelamatan Kearsipan</h4>
                                <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded-md shrink-0">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                    {{ $uPenyelamatanArsip?->accepting_applications === false ? 'Pengajuan ditutup' : 'Sisa: '.($uPenyelamatanArsip?->remaining_quota ?? 8).' Kuota' }}
                                </span>
                            </div>
                            <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">Restorasi naskah kuno bersejarah, alih media digital & preservasi arsip.</p>
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div class="pt-3 flex items-center justify-between gap-3 border-t border-slate-100 shrink-0">
                        <span class="text-[11px] text-slate-500 font-medium">Terbuka MBKM & SMK</span>
                        <button type="button" 
                                @click="openQuotaModal = false" 
                                class="min-h-[44px] px-5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition cursor-pointer">
                            Tutup
                        </button>
                    </div>

                </div>
            </div>
        </div>

    </body>
</html>