@extends('admin.system-settings.layout')

@section('content')
    {{-- Daftar kategori untuk HP (menu kiri disembunyikan di bawah 1024px) --}}
    <div class="lg:hidden bg-white border border-slate-200 rounded-2xl p-3 space-y-3">
        @foreach ($nav['groups'] as $group => $items)
            <div>
                <p class="px-3 text-[11px] font-black uppercase tracking-wider text-slate-400">{{ $group }}</p>
                @foreach ($items as $item)
                    <a href="{{ $item['url'] }}" class="flex items-center justify-between gap-2 min-h-[44px] px-3 rounded-xl text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        <span>{{ $item['label'] }}</span>
                        @if ($item['changed'] > 0)
                            <span class="text-[11px] font-bold text-amber-700 bg-amber-50 rounded-full px-2 py-0.5">{{ $item['changed'] }} diubah</span>
                        @endif
                    </a>
                @endforeach
            </div>
        @endforeach
        <a href="{{ route('admin.system_settings.history') }}" class="flex items-center min-h-[44px] px-3 rounded-xl text-sm font-semibold text-slate-700 hover:bg-slate-50">Riwayat</a>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
        <section class="bg-white border border-slate-200 rounded-2xl p-4">
            <h3 class="text-sm font-black text-slate-900">Perlu dicek</h3>
            @forelse ($summary['warnings'] as $warning)
                <a href="{{ $warning['url'] }}" class="mt-2 block p-3 rounded-xl bg-amber-50 border border-amber-200">
                    <span class="block text-sm font-bold text-amber-900">{{ $warning['message'] }}</span>
                    <span class="block text-xs text-amber-800">{{ $warning['detail'] }}</span>
                </a>
            @empty
                <p class="mt-2 text-sm text-slate-500">Tidak ada yang perlu dicek.</p>
            @endforelse
        </section>

        <section class="bg-white border border-slate-200 rounded-2xl p-4">
            <h3 class="text-sm font-black text-slate-900">Terjadwal</h3>
            @forelse ($summary['pending'] as $row)
                <div class="mt-2 p-3 rounded-xl border border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-slate-900">{{ $row['label'] }}</p>
                        <p class="text-xs text-slate-500">{{ $row['old_text'] }} menjadi {{ $row['new_text'] }}, mulai {{ $row['effective_at'] }}</p>
                    </div>
                    <form method="POST" action="{{ route('admin.system_settings.cancel', $row['id']) }}">
                        @csrf
                        <button type="submit" class="min-h-[44px] px-4 rounded-xl border border-slate-300 text-xs font-bold text-slate-700">Batalkan</button>
                    </form>
                </div>
            @empty
                <p class="mt-2 text-sm text-slate-500">Belum ada perubahan terjadwal.</p>
            @endforelse
        </section>

        <section class="bg-white border border-slate-200 rounded-2xl p-4">
            <h3 class="text-sm font-black text-slate-900">Perubahan terbaru</h3>
            @forelse ($summary['recent'] as $row)
                <div class="mt-2 p-3 rounded-xl border border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <div class="min-w-0">
                        <p class="text-sm font-bold text-slate-900">{{ $row['label'] }}</p>
                        <p class="text-xs text-slate-500">{{ $row['old_text'] }} menjadi {{ $row['new_text'] }} oleh {{ $row['user'] }}, {{ $row['created_at'] }}</p>
                    </div>
                    @if ($row['can_revert'])
                        <form method="POST" action="{{ route('admin.system_settings.revert', $row['id']) }}">
                            @csrf
                            <button type="submit" class="min-h-[44px] px-4 rounded-xl border border-slate-300 text-xs font-bold text-slate-700">Kembalikan</button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="mt-2 text-sm text-slate-500">Belum ada perubahan.</p>
            @endforelse
        </section>

        <section class="bg-white border border-slate-200 rounded-2xl p-4">
            <h3 class="text-sm font-black text-slate-900">Persiapan tahun baru</h3>
            <div class="mt-2 space-y-1">
                @foreach ($summary['preparation'] as $link)
                    <a href="{{ $link['url'] }}" class="flex items-center min-h-[44px] px-3 rounded-xl text-sm font-semibold text-blue-700 hover:bg-blue-50">{{ $link['label'] }}</a>
                @endforeach
            </div>
        </section>

        <section class="bg-white border border-slate-200 rounded-2xl p-4">
            <h3 class="text-sm font-black text-slate-900">Ekspor dan impor</h3>
            <div class="mt-2 flex flex-col sm:flex-row gap-2">
                <a href="{{ route('admin.system_settings.export') }}"
                   class="flex-1 inline-flex items-center justify-center min-h-[44px] px-4 rounded-xl border border-slate-300 text-sm font-bold text-slate-700 hover:bg-slate-50">Unduh pengaturan</a>
                <form method="POST" action="{{ route('admin.system_settings.import') }}" enctype="multipart/form-data"
                      x-data class="flex-1">
                    @csrf
                    <label class="flex items-center justify-center min-h-[44px] px-4 rounded-xl border border-slate-300 text-sm font-bold text-slate-700 hover:bg-slate-50 cursor-pointer">
                        Impor dari berkas
                        <input type="file" name="berkas" accept="application/json,.json" data-max-kb="1024" class="hidden" @change="$el.form.submit()">
                    </label>
                </form>
            </div>
            @error('berkas')
                <p class="mt-2 text-xs font-bold text-rose-700">{{ $message }}</p>
            @enderror
        </section>
    </div>
@endsection
