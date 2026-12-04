<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            <div>
                <h2 class="font-black text-xl sm:text-2xl text-gray-900 tracking-tight">Pengaturan Sistem</h2>
                <p class="text-xs sm:text-sm text-gray-500 mt-1">Atur tampilan dokumen dan alur kerja tanpa mengubah kode.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="lg:flex lg:gap-6 lg:items-start">
                <aside class="hidden lg:block lg:w-64 shrink-0">
                    @include('admin.system-settings.partials.nav', ['nav' => $nav])
                </aside>

                <main class="min-w-0 flex-1 space-y-4">
                    @unless (request()->routeIs('admin.system_settings.index'))
                        <a href="{{ route('admin.system_settings.index') }}" class="lg:hidden inline-flex items-center min-h-[44px] text-sm font-bold text-blue-600">
                            Semua kategori
                        </a>
                    @endunless

                    @include('admin.system-settings.partials.search', ['nav' => $nav])

                    @if (session('success'))
                        <div class="p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-800 rounded-xl text-sm font-bold">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="p-4 bg-rose-50 border-l-4 border-rose-500 text-rose-800 rounded-xl text-sm">
                            <ul class="list-disc pl-5 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @yield('content')
                </main>
            </div>
        </div>
    </div>
</x-app-layout>
