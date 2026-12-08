@php
    $assets = app(\App\Support\PortalAssets::class);
    $slots = $guides ? \App\Support\PortalAssets::GUIDES : \App\Support\PortalAssets::IMAGES;
@endphp
<section class="rounded-2xl border border-slate-200 bg-white p-4 sm:p-6">
    <h4 class="text-base font-bold text-slate-900">{{ $guides ? 'Buku panduan per peran' : 'Logo dan favicon' }}</h4>
    <p class="mt-1 text-sm text-slate-600">{{ $guides ? 'PDF hanya dapat diunduh oleh akun dengan peran yang dipilih.' : 'Logo ini dipakai pada header situs. Logo dokumen resmi diatur pada bagian Dokumen.' }}</p>

    <div class="mt-3 divide-y divide-slate-100">
        @foreach ($slots as $slot => $label)
            @php
                $hasFile = $assets->file($slot) !== null;
                $accept = $guides ? 'application/pdf,.pdf' : ($slot === 'favicon' ? 'image/png' : 'image/png,image/jpeg,image/webp');
                $hint = $guides ? 'PDF, maksimum 10 MB.' : ($slot === 'favicon' ? 'PNG persegi, 16–512 piksel, maksimum 1 MB.' : 'PNG, JPG atau WebP, maksimum 2 MB dan 2048 piksel.');
            @endphp
            <div class="py-4">
                <form method="POST" enctype="multipart/form-data" action="{{ route('admin.system_settings.portal_assets.store', $slot) }}">
                    @csrf
                    <label for="asset-{{ $slot }}" class="block text-sm font-semibold text-slate-900">{{ $label }}</label>
                    <p id="asset-hint-{{ $slot }}" class="mb-2 text-sm text-slate-600">{{ $hint }}</p>
                    @if (!$guides && $hasFile)
                        <img src="{{ \App\Support\PortalAssets::imageUrl($slot) }}" alt="{{ $label }}" class="mb-2 h-10 max-w-full object-contain">
                    @endif
                    <div class="flex flex-wrap items-center gap-2">
                        <input id="asset-{{ $slot }}" name="file" type="file" accept="{{ $accept }}" data-max-kb="{{ \App\Support\PortalAssets::maxKb($slot) }}" required aria-describedby="asset-hint-{{ $slot }}" class="min-h-[44px] w-full text-sm sm:w-auto">
                        <button class="min-h-[44px] rounded-xl bg-blue-700 px-4 text-sm font-semibold text-white">{{ $hasFile ? 'Ganti berkas' : 'Unggah berkas' }}</button>
                    </div>
                </form>
                @if ($hasFile)
                    <div class="mt-2 flex flex-wrap gap-2">
                        @if ($guides)
                            <a href="{{ route('admin.system_settings.portal_assets.guide', $slot) }}" class="inline-flex min-h-[44px] items-center rounded-xl border border-slate-300 px-4 text-sm font-semibold">Unduh PDF</a>
                        @endif
                        <form method="POST" action="{{ route('admin.system_settings.portal_assets.destroy', $slot) }}">
                            @csrf
                            @method('DELETE')
                            <button class="min-h-[44px] rounded-xl border border-rose-300 px-4 text-sm font-semibold text-rose-700">{{ $guides ? 'Hapus panduan' : 'Pakai bawaan' }}</button>
                        </form>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</section>
