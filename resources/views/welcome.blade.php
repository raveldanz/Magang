@php
    $home = \App\Support\SiteHome::home();
    $footer = \App\Support\SiteHome::footer();
    $contactEmail = \App\Support\SiteIdentity::contact('email');
    $contactWebsite = \App\Support\SiteIdentity::contact('situs');
    $siteAnnouncements = app(\App\Services\Settings\AnnouncementManager::class)->visibleTo(null);
    $scrollable = $home['has_details'] || $home['has_custom_copy'] || $siteAnnouncements->isNotEmpty() || $contactEmail || $contactWebsite;
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ \App\Support\SiteIdentity::name('Portal Magang Resmi - Dinas Perpustakaan dan Kearsipan Kota Surabaya') }}</title>

        @include('layouts.partials.portal-favicons', ['faviconVariant' => 'public'])

        <!-- Fonts: Plus Jakarta Sans -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" media="print" onload="this.media='all'">

        <!-- Scripts dan Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @include('layouts.partials.site-theme')
    </head>
    <body class="app-readable bg-[#F5F8FC] text-slate-900 font-sans antialiased selection:bg-blue-100 selection:text-blue-700 min-h-screen @unless($scrollable) lg:h-screen lg:h-[100dvh] lg:overflow-hidden @endunless flex flex-col justify-between"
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
                
                <!-- Logo dan Brand Dispusip Surabaya -->
                <a href="{{ url('/') }}" class="flex items-center gap-2 sm:gap-4 min-w-0 flex-1 sm:flex-initial min-h-[44px] py-1 group" title="Portal Magang Dispusip Kota Surabaya">
                    <img src="{{ \App\Support\PortalAssets::imageUrl('logo-pemkot') ?? asset('images/logoPemkotSBY.png') }}" alt="Logo Pemkot Surabaya"
                         class="h-8 sm:h-10 w-auto object-contain shrink-0"
                         style="aspect-ratio: 960/1234; height: 36px; width: auto; object-fit: contain;">
                    <div class="h-6 w-px bg-slate-200 shrink-0"></div>
                    <img src="{{ \App\Support\PortalAssets::imageUrl('logo-instansi') ?? asset('images/logos/dispusip.png') }}" alt="Logo Dispusip Surabaya"
                         class="h-8 sm:h-10 w-auto object-contain shrink-0"
                         style="height: 36px; width: auto; object-fit: contain;">
                    <div class="flex flex-col min-w-0">
                        <span class="text-xs sm:text-sm font-extrabold tracking-tight text-slate-900 leading-tight truncate">{{ \App\Support\SiteIdentity::name('Portal Magang Dispusip') }}</span>
                        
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
                    @if (auth()->check() || \App\Support\GalleryPolicy::publicEnabled())
                    <a href="{{ route('public.projects.index') }}" 
                       class="inline-flex items-center gap-1.5 px-3 py-2 text-xs sm:text-sm font-bold text-slate-700 hover:text-blue-600 transition rounded-xl hover:bg-slate-50">
                        <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                        <span>Proyek Dinas</span>
                    </a>
                    @endif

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
                    @if (auth()->check() || \App\Support\GalleryPolicy::publicEnabled())
                    <a href="{{ route('public.projects.index') }}" 
                       class="min-h-[44px] flex items-center justify-between px-3 py-2.5 rounded-xl text-sm font-bold text-slate-800 hover:text-blue-600 hover:bg-blue-50/70 transition">
                        <div class="flex items-center gap-3">
                            <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                            <span>Proyek Dinas</span>
                        </div>
                        <span class="px-2.5 py-0.5 text-[11px] font-bold bg-blue-100 text-blue-700 rounded-full shrink-0">Katalog</span>
                    </a>
                    @endif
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
        @include('partials.site-announcements', ['announcementViewer' => null, 'siteAnnouncements' => $siteAnnouncements])

        <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full flex-1 flex @if($home['has_details']) flex-col gap-8 py-6 sm:py-10 @else items-center justify-center py-4 @unless($scrollable) lg:py-0 @endunless @endif">
            <div class="w-full grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-12 items-center">
                
                <!-- Kolom Kiri: Hero dan Action -->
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
                            {{ $home['title'] }} @if($home['emphasis'] !== '')<span class="text-blue-600 inline-block">{{ $home['emphasis'] }}</span>@endif
                        </h1>

                        <!-- Deskripsi Sistem Informasi Resmi -->
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed max-w-2xl">
                            {{ $home['description'] }}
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
                        <div class="pt-3 border-t border-slate-100 lg:border-slate-200/80 flex flex-col sm:flex-row sm:items-center @if($contactEmail || $contactWebsite) flex-wrap @endif gap-1.5 sm:gap-x-4 text-xs text-slate-500">
                            <div class="flex items-center gap-1.5 font-medium">
                                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <span>{{ \App\Support\SiteIdentity::contact('alamat') }}</span>
                            </div>
                            <div class="flex items-center gap-1.5 font-medium">
                                <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                <span>{{ \App\Support\SiteIdentity::contact('telepon') }}</span>
                            </div>
                            @if($contactEmail)
                                <a class="font-medium text-blue-700 underline break-all" href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>
                            @endif
                            @if($contactWebsite)
                                <a class="font-medium text-blue-700 underline" href="{{ $contactWebsite }}">Situs instansi</a>
                            @endif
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
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-blue-100 text-blue-700 whitespace-nowrap shrink-0">Terbuka MBKM dan SMK</span>
                        </div>

                        {{-- 4 Unit Divisi Dispusip --}}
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
                                <p class="text-[11px] text-slate-500 mt-1 line-clamp-1">Administrasi umum, kepegawaian, tata persuratan, perencanaan dan keuangan.</p>
                            </div>

                            <!-- Bidang 2: Bidang Pembinaan dan Pengelolaan Perpustakaan -->
                            <div class="p-3.5 rounded-2xl bg-slate-50/80 hover:bg-blue-50/40 border border-slate-200/70 hover:border-blue-200 transition group">
                                <div class="flex items-center justify-between gap-2">
                                    <h3 class="text-xs font-bold text-slate-900 group-hover:text-blue-700 transition">Pembinaan dan Pengelolaan Perpustakaan</h3>
                                    <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-700 bg-emerald-100/70 px-2 py-0.5 rounded-md shrink-0">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                        {{ $uPerpus?->accepting_applications === false ? 'Pengajuan ditutup' : 'Sisa: '.($uPerpus?->remaining_quota ?? 9).' Kuota' }}
                                    </span>
                                </div>
                                <p class="text-[11px] text-slate-500 mt-1 line-clamp-1">Pengembangan perpustakaan, otomasi katalog OPAC dan layanan pemustaka.</p>
                            </div>

                            <!-- Bidang 3: Bidang Pembinaan dan Layanan Kearsipan -->
                            <div class="p-3.5 rounded-2xl bg-slate-50/80 hover:bg-blue-50/40 border border-slate-200/70 hover:border-blue-200 transition group">
                                <div class="flex items-center justify-between gap-2">
                                    <h3 class="text-xs font-bold text-slate-900 group-hover:text-blue-700 transition">Pembinaan dan Layanan Kearsipan</h3>
                                    <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-700 bg-emerald-100/70 px-2 py-0.5 rounded-md shrink-0">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                        {{ $uLayananArsip?->accepting_applications === false ? 'Pengajuan ditutup' : 'Sisa: '.($uLayananArsip?->remaining_quota ?? 8).' Kuota' }}
                                    </span>
                                </div>
                                <p class="text-[11px] text-slate-500 mt-1 line-clamp-1">Pembinaan kearsipan instansi, pemanfaatan arsip dinamis dan statis.</p>
                            </div>

                            <!-- Bidang 4: Bidang Pengelolaan, Perlindungan, dan Penyelamatan Kearsipan -->
                            <div class="p-3.5 rounded-2xl bg-slate-50/80 hover:bg-blue-50/40 border border-slate-200/70 hover:border-blue-200 transition group">
                                <div class="flex items-center justify-between gap-2">
                                    <h3 class="text-xs font-bold text-slate-900 group-hover:text-blue-700 transition">Pengelolaan, Perlindungan dan Penyelamatan Kearsipan</h3>
                                    <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-700 bg-emerald-100/70 px-2 py-0.5 rounded-md shrink-0">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                        {{ $uPenyelamatanArsip?->accepting_applications === false ? 'Pengajuan ditutup' : 'Sisa: '.($uPenyelamatanArsip?->remaining_quota ?? 8).' Kuota' }}
                                    </span>
                                </div>
                                <p class="text-[11px] text-slate-500 mt-1 line-clamp-1">Restorasi naskah kuno bersejarah, alih media digital dan preservasi arsip.</p>
                            </div>

                        </div>

                        <!-- Footer Catatan -->
                        @if($home['legacy_requirements'])
                            <div class="p-3 bg-blue-50/70 rounded-xl border border-blue-100 text-[11px] text-blue-900 leading-relaxed font-medium">
                                {{ $home['legacy_requirements'] }}
                            </div>
                        @endif

                    </div>
                </div>

            </div>
            @if($home['has_details'])
                @include('partials.site-home-details')
            @endif
        </main>

        <!-- Footer -->
        <footer class="w-full bg-white border-t border-slate-200/80 py-3 shrink-0">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-1 text-xs text-slate-500 text-center sm:text-left">
                <p>&copy; {{ $footer['year'] }} {{ $footer['copyright'] }}</p>
                @if($footer['description'] !== '')
                    <p class="text-[11px] text-slate-400 font-medium">{{ $footer['description'] }}</p>
                @endif
                @if($footer['url'])
                    <a class="font-medium text-blue-700 underline" href="{{ $footer['url'] }}">{{ $footer['link_label'] }}</a>
                @endif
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
                            <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">Administrasi umum, kepegawaian, tata persuratan, perencanaan dan keuangan.</p>
                        </div>

                        <!-- Bidang 2 -->
                        <div class="p-3 rounded-2xl bg-slate-50/80 border border-slate-200/80">
                            <div class="flex items-center justify-between gap-2">
                                <h4 class="text-xs font-bold text-slate-900">Pembinaan dan Pengelolaan Perpustakaan</h4>
                                <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded-md shrink-0">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                    {{ $uPerpus?->accepting_applications === false ? 'Pengajuan ditutup' : 'Sisa: '.($uPerpus?->remaining_quota ?? 9).' Kuota' }}
                                </span>
                            </div>
                            <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">Pengembangan perpustakaan, otomasi katalog OPAC dan layanan pemustaka.</p>
                        </div>

                        <!-- Bidang 3 -->
                        <div class="p-3 rounded-2xl bg-slate-50/80 border border-slate-200/80">
                            <div class="flex items-center justify-between gap-2">
                                <h4 class="text-xs font-bold text-slate-900">Pembinaan dan Layanan Kearsipan</h4>
                                <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded-md shrink-0">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                    {{ $uLayananArsip?->accepting_applications === false ? 'Pengajuan ditutup' : 'Sisa: '.($uLayananArsip?->remaining_quota ?? 8).' Kuota' }}
                                </span>
                            </div>
                            <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">Pembinaan kearsipan instansi, pemanfaatan arsip dinamis dan statis.</p>
                        </div>

                        <!-- Bidang 4 -->
                        <div class="p-3 rounded-2xl bg-slate-50/80 border border-slate-200/80">
                            <div class="flex items-center justify-between gap-2">
                                <h4 class="text-xs font-bold text-slate-900">Pengelolaan, Perlindungan dan Penyelamatan Kearsipan</h4>
                                <span class="inline-flex items-center gap-1 text-[10px] font-bold text-emerald-700 bg-emerald-100 px-2 py-0.5 rounded-md shrink-0">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                    {{ $uPenyelamatanArsip?->accepting_applications === false ? 'Pengajuan ditutup' : 'Sisa: '.($uPenyelamatanArsip?->remaining_quota ?? 8).' Kuota' }}
                                </span>
                            </div>
                            <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">Restorasi naskah kuno bersejarah, alih media digital dan preservasi arsip.</p>
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div class="pt-3 flex items-center justify-between gap-3 border-t border-slate-100 shrink-0">
                        <span class="text-[11px] text-slate-500 font-medium">Terbuka MBKM dan SMK</span>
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
