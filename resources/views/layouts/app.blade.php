<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth overflow-x-clip w-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        {{-- Dibaca penjaga unggah & simpan-isian otomatis di resources/js/app.js --}}
        <meta name="upload-file-max-kb" content="{{ \App\Support\UploadLimits::phpFileMaxKb() }}">
        <meta name="upload-post-max-kb" content="{{ \App\Support\UploadLimits::phpPostMaxKb() }}">
        @if (session('success') || session('status'))
            <meta name="flash-success" content="1">
        @endif

        <title>@hasSection('title')@yield('title') - @endif{{ config('app.name', 'Portal Magang Dispusip — Dinas Perpustakaan dan Kearsipan Kota Surabaya') }}</title>

        <!-- Favicon Portal Magang (Official Dispusip) -->
        <link rel="icon" type="image/png" sizes="32x32" href="data:image/png;base64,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">
        <link rel="shortcut icon" href="data:image/png;base64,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">
        <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=6">
        <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}?v=6">
        <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=6">
        <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=6">
        <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('android-chrome-192x192.png') }}?v=6">
        <link rel="manifest" href="{{ asset('site.webmanifest') }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" media="print" onload="this.media='all'" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            [x-cloak] { display: none !important; }
            html, body {
                max-width: 100vw;
                overflow-x: clip;
            }
        </style>
    </head>
    @php
        // Jumlah pesan chat belum dibaca (badge navbar); diperbarui live oleh resources/js/chat/notifier.js
        $chatUnread = auth()->check() ? app(\App\Services\Chat\ChatService::class)->unreadTotalForNavbar(auth()->user()) : 0;
    @endphp
    <body class="app-readable font-sans antialiased bg-[#F5F8FC] text-slate-900 overflow-x-clip w-full relative" x-data="{}"
          @auth
          data-chat-summary-url="{{ route('chat.api.summary', [], false) }}"
          data-chat-user="{{ auth()->id() }}"
          data-chat-unread="{{ $chatUnread }}"
          data-chat-poll-visible="{{ config('chat.poll.summary_visible') }}"
          data-chat-poll-hidden="{{ config('chat.poll.summary_hidden') }}"
          @endauth>
        <div class="min-h-screen bg-[#F5F8FC] w-full overflow-x-clip flex flex-col">
            
            <header class="sticky top-0 z-50 bg-white w-full border-b border-slate-200/80">
                @if(session()->has('impersonator_id'))
                    <aside aria-label="Impersonation Alert" class="bg-gradient-to-r from-amber-600 via-rose-600 to-red-600 text-white shadow-md border-b border-rose-700/60 w-full overflow-hidden">
                        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex flex-col sm:flex-row items-center justify-between gap-2 min-h-[44px]">
                            <div class="flex items-center gap-2.5 text-xs sm:text-sm font-medium text-white/95 tracking-normal min-w-0 max-w-full">
                                <span class="relative flex h-3 w-3 shrink-0 items-center justify-center">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2 w-2 bg-white"></span>
                                </span>
                                <span class="truncate">
                                    Mode Penyamaran: <strong class="font-bold text-white">{{ auth()->user()->name }}</strong> 
                                    <span class="inline-flex items-center font-bold tracking-wider text-[10px] bg-white/20 px-1.5 py-0.5 rounded ml-1 border border-white/25">
                                        {{ auth()->user()->roleLabel() }}
                                    </span>
                                </span>
                            </div>
                            <form action="{{ route('admin.impersonate.leave') }}" method="POST" class="shrink-0 m-0 w-full sm:w-auto">
                                @csrf
                                <button type="submit" class="w-full sm:w-auto min-h-[44px] sm:min-h-[34px] inline-flex items-center justify-center gap-1.5 px-3.5 py-1.5 bg-white hover:bg-rose-50 text-rose-700 text-xs font-bold rounded-xl shadow-xs transition active:scale-95 cursor-pointer border border-white/40">
                                    <svg class="w-3.5 h-3.5 text-rose-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                    </svg>
                                    <span>Kembali</span>
                                </button>
                            </form>
                        </div>
                    </aside>
                @endif

                @if (auth()->user()?->role === 'universitas' && ! \App\Support\RoleWorkflow::institutionAdminEnabled())
                    <nav class="mx-auto flex max-w-7xl items-center justify-end gap-4 px-4" aria-label="Akun">
                        <a href="{{ route('profile.edit') }}" class="inline-flex min-h-[44px] items-center text-sm font-semibold text-slate-800">Profil saya</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="min-h-[44px] text-sm font-semibold text-slate-800">Keluar</button>
                        </form>
                    </nav>
                @else
                    @include('layouts.navigation')
                @endif
            </header>

            @include('layouts.partials.temporary-credentials')

            {{-- Peringatan password bawaan/sementara: tampil di setiap halaman sampai password diganti
                 (di production juga dipaksa oleh EnsurePasswordChanged) --}}
            @auth
                @if (auth()->user()->must_change_password && !session()->has('impersonator_id'))
                    <aside aria-label="Peringatan Keamanan Password" class="bg-amber-50 border-b border-amber-300 w-full">
                        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                            <p class="text-xs sm:text-sm text-amber-900 flex items-start gap-2">
                                <svg class="w-4 h-4 mt-0.5 shrink-0 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                <span><strong>Akun Anda masih memakai password bawaan/sementara.</strong> Password ini diketahui orang lain (pembuat akun atau publik). Segera ganti password Anda — peringatan ini akan terus tampil sampai password diganti.</span>
                            </p>
                            <a href="{{ route('profile.edit') }}#update-password" class="shrink-0 inline-flex items-center justify-center min-h-[44px] sm:min-h-[40px] px-4 py-2 bg-amber-600 hover:bg-amber-700 text-white text-xs sm:text-sm font-bold rounded-xl shadow-xs transition">
                                Ganti Password Sekarang
                            </a>
                        </div>
                    </aside>
                @endif
            @endauth

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow-xs w-full border-b border-slate-100 relative z-30">
                    <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8 w-full">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content (flex-1 agar pas memenuhi sisa layar tanpa memaksa ruang kosong) -->
            <main class="w-full flex-1 overflow-x-hidden">
                {{ $slot }}
            </main>

        </div>

        <!-- Global Toast Notification System (Alpine.js) -->
        <div x-data="{
            toasts: [],
            init() {
                @if(session('success'))
                    this.add('success', @js((string) (session('success'))));
                @endif
                @if(session('error'))
                    this.add('error', @js((string) (session('error'))));
                @endif
                @if(session('warning'))
                    this.add('warning', @js((string) (session('warning'))));
                @endif
                @if(session('status'))
                    this.add('info', @js((string) (session('status'))));
                @endif
                @if($errors->any() && ! session('error'))
                    this.add('error', 'Data belum tersimpan. Periksa tulisan berwarna merah pada halaman ini.');
                @endif
            },
            add(type, message) {
                const id = Date.now() + Math.random();
                this.toasts.push({ id, type, message });
                // Pesan galat tetap tampil sampai ditutup; pesan lain hilang setelah 8 detik.
                if (type !== 'error') setTimeout(() => this.remove(id), 8000);
            },
            remove(id) {
                this.toasts = this.toasts.filter(t => t.id !== id);
            }
        }"
        @toast.window="add($event.detail.type || 'info', $event.detail.message)"
        data-toast-root
        class="fixed bottom-4 right-3 sm:right-4 z-50 flex flex-col space-y-2 pointer-events-none max-w-[calc(100vw-1.5rem)] sm:max-w-sm w-full"
        style="z-index: 99999;">
            <template x-for="t in toasts" :key="t.id">
                <div x-show="true"
                     x-transition:enter="transition ease-out duration-300 transform"
                     x-transition:enter-start="opacity-0 translate-y-3 scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                     x-transition:leave="transition ease-in duration-200 transform"
                     x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                     x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                     :role="t.type === 'error' ? 'alert' : 'status'"
                     class="pointer-events-auto p-3.5 sm:p-4 rounded-2xl shadow-xl border-2 flex items-start gap-3 backdrop-blur-md transition-all text-sm sm:text-base"
                     :class="{
                         'bg-white/95 border-emerald-200 text-emerald-900 shadow-emerald-500/10': t.type === 'success',
                         'bg-white/95 border-rose-200 text-rose-900 shadow-rose-500/10': t.type === 'error',
                         'bg-white/95 border-amber-200 text-amber-900 shadow-amber-500/10': t.type === 'warning',
                         'bg-white/95 border-blue-200 text-blue-900 shadow-blue-500/10': t.type === 'info'
                     }">
                    <div class="flex-1 min-w-0 font-medium leading-snug break-words" x-text="t.message"></div>
                    <button type="button" @click="remove(t.id)" class="shrink-0 min-w-[44px] min-h-[44px] sm:min-w-[36px] sm:min-h-[36px] flex items-center justify-center rounded-xl text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition cursor-pointer" aria-label="Tutup pesan">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </template>
        </div>

        @auth
        <!-- Toast Pesan Chat Baru (dipicu chat-notifier.js) -->
        <div x-data="chatToasts" @chat-toast.window="push($event.detail)"
             class="fixed top-20 sm:top-24 inset-x-3 sm:inset-x-auto sm:right-4 sm:w-96 max-w-[calc(100vw-1.5rem)] space-y-2 pointer-events-none" style="z-index: 99998;"
             aria-live="polite">
            <template x-for="t in items" :key="t.id">
                <a :href="t.url" @click="if (window.__chatOpenConversation) { $event.preventDefault(); window.__chatOpenConversation(t.conversation_id); remove(t.id); }"
                   x-transition:enter="transition ease-out duration-300 transform"
                   x-transition:enter-start="opacity-0 -translate-y-2 scale-95"
                   x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                   class="pointer-events-auto flex items-start gap-3 p-3.5 rounded-2xl bg-white/95 border border-blue-100 shadow-xl shadow-blue-500/10 backdrop-blur-md hover:bg-white transition">
                    <span class="w-10 h-10 rounded-full text-white text-sm font-bold flex items-center justify-center shrink-0"
                          :style="{ backgroundColor: t.sender.color }" x-text="t.sender.initials"></span>
                    <span class="flex-1 min-w-0">
                        <span class="block text-xs font-bold text-blue-600">Pesan baru</span>
                        <span class="block text-sm font-bold text-slate-900 truncate" x-text="t.title"></span>
                        <span class="block text-xs text-slate-600 line-clamp-2" x-text="t.preview"></span>
                    </span>
                    <button type="button" @click.prevent.stop="remove(t.id)" class="shrink-0 min-w-[44px] min-h-[44px] sm:min-w-[32px] sm:min-h-[32px] flex items-center justify-center rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition cursor-pointer" aria-label="Tutup">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </a>
            </template>
        </div>
        @endauth

        <!-- Global Double-Confirmation Delete Modal Component -->
        <x-confirm-delete-modal />

        <!-- Global Double-Confirmation Reset Password Modal Component -->
        <x-confirm-reset-modal />

        <!-- Global Confirmation Modal untuk aksi non-destruktif (buat akun, minta revisi, dll.) -->
        <x-confirm-action-modal />

        <!-- Global Triple-Confirmation Bulk Action Modal Component -->
        <x-bulk-action-modal />

        @auth
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                function subscribePush(registration) {
                    const vapidPublicKey = '{{ config("services.vapid.public_key", "") }}';
                    if (!vapidPublicKey) return;
                    const applicationServerKey = urlB64ToUint8Array(vapidPublicKey);
                    registration.pushManager.subscribe({
                        userVisibleOnly: true,
                        applicationServerKey: applicationServerKey
                    }).then(function(subscription) {
                        fetch('/push-subscriptions', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify(subscription)
                        });
                    }).catch(function(err) {
                        console.log('Failed to subscribe the user: ', err);
                    });
                }

                if ('serviceWorker' in navigator && 'PushManager' in window) {
                    navigator.serviceWorker.register('/sw.js').then(function(registration) {
                        console.log('Service Worker registered with scope:', registration.scope);

                        // Hanya sinkronkan langganan secara diam-diam jika izin notifikasi sudah diberikan sebelumnya.
                        if (typeof Notification !== 'undefined' && Notification.permission === 'granted') {
                            subscribePush(registration);
                        }

                        window.enableWebPushNotifications = function() {
                            if (typeof Notification === 'undefined') return Promise.resolve('unsupported');
                            return Notification.requestPermission().then(function(permission) {
                                if (permission === 'granted') {
                                    subscribePush(registration);
                                }
                                return permission;
                            });
                        };
                    }).catch(function(error) {
                        console.log('Service Worker registration failed:', error);
                    });
                }
                
                function urlB64ToUint8Array(base64String) {
                    const padding = '='.repeat((4 - base64String.length % 4) % 4);
                    const base64 = (base64String + padding)
                        .replace(/\-/g, '+')
                        .replace(/_/g, '/');
                    const rawData = window.atob(base64);
                    const outputArray = new Uint8Array(rawData.length);
                    for (let i = 0; i < rawData.length; ++i) {
                        outputArray[i] = rawData.charCodeAt(i);
                    }
                    return outputArray;
                }
            });
        </script>
        @endauth
        @stack('scripts')
    </body>
</html>
