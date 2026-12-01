@extends('admin.system-settings.layout')

@section('content')
    @php
        $asText = fn ($v) => is_bool($v) ? ($v ? '1' : '0') : (string) $v;
    @endphp

    <form method="POST" action="{{ route('admin.system_settings.store') }}" x-data="{ berlaku: 'sekarang' }" class="space-y-4">
        @csrf
        <input type="hidden" name="kategori" value="{{ $kategori }}">
        <input type="hidden" name="bagian" value="{{ $bagian }}">

        <div>
            <h3 class="text-lg font-black text-slate-900">Tinjau perubahan</h3>
            <p class="text-xs text-slate-500">Periksa daftar di bawah. Belum ada yang disimpan.</p>
        </div>

        @if (! empty($ignored))
            <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-900">
                <p class="font-bold">Kunci tidak dikenal diabaikan:</p>
                <p class="mt-1 break-words">{{ implode(', ', $ignored) }}</p>
            </div>
        @endif

        @if (! empty($pejabat))
            <div class="bg-white border border-slate-200 rounded-2xl px-4 sm:px-6">
                <p class="pt-4 text-sm font-bold text-slate-900">Pejabat baru ({{ count($pejabat) }})</p>
                <p class="text-xs text-slate-500">Dibuat sebagai pejabat baru tanpa gambar tanda tangan dan stempel, berlaku sekarang.</p>
                @foreach ($pejabat as $i => $p)
                    <div class="py-3 border-b border-slate-100 last:border-0 text-sm break-words">
                        {{ $p['name'] }}, {{ $p['position'] }} ({{ implode(' dan ', $p['documents']) }})
                        @foreach (['name', 'position', 'rank', 'nip', 'mandate_text', 'starts_on', 'ends_on'] as $field)
                            <input type="hidden" name="pejabat[{{ $i }}][{{ $field }}]" value="{{ $p[$field] ?? '' }}">
                        @endforeach
                        <input type="hidden" name="pejabat[{{ $i }}][is_acting]" value="{{ ! empty($p['is_acting']) ? '1' : '0' }}">
                        @foreach ($p['documents'] as $document)
                            <input type="hidden" name="pejabat[{{ $i }}][documents][]" value="{{ $document }}">
                        @endforeach
                    </div>
                @endforeach
            </div>
        @endif

        <div class="bg-white border border-slate-200 rounded-2xl px-4 sm:px-6 @if (empty($rows)) hidden @endif">
            @foreach ($rows as $row)
                <div class="py-4 border-b border-slate-100 last:border-0">
                    <p class="text-sm font-bold text-slate-900">{{ $row['label'] }}</p>
                    <div class="mt-1 grid grid-cols-1 sm:grid-cols-2 gap-2 text-sm">
                        <div class="p-3 rounded-xl bg-slate-50 min-w-0 break-words"><span class="block text-[11px] font-bold text-slate-400">Lama</span>{{ $row['old_text'] }}</div>
                        <div class="p-3 rounded-xl bg-emerald-50 min-w-0 break-words"><span class="block text-[11px] font-bold text-emerald-700">Baru</span>{{ $row['new_text'] }}</div>
                    </div>
                    @if ($row['risky'])
                        @include('admin.system-settings.partials.impact', ['row' => $row])
                    @endif
                    <input type="hidden" name="settings[{{ $row['key'] }}]" value="{{ $asText($row['new']) }}">
                    <input type="hidden" name="expected[{{ $row['key'] }}]" value="{{ $asText($row['expected']) }}">
                </div>
            @endforeach
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-4 space-y-3">
            <label class="flex items-center gap-3 min-h-[44px]">
                <input type="radio" name="berlaku" value="sekarang" x-model="berlaku" class="w-5 h-5">
                <span class="text-sm font-bold text-slate-800">Berlaku sekarang</span>
            </label>
            <label class="flex items-center gap-3 min-h-[44px]">
                <input type="radio" name="berlaku" value="tanggal" x-model="berlaku" class="w-5 h-5">
                <span class="text-sm font-bold text-slate-800">Berlaku mulai</span>
            </label>
            <div x-show="berlaku === 'tanggal'" x-cloak>
                <label for="tanggal" class="sr-only">Tanggal berlaku</label>
                <input id="tanggal" type="date" name="tanggal" min="{{ $minDate }}" class="w-full sm:w-64 min-h-[44px] rounded-xl border-slate-300 text-sm">
            </div>
            <div>
                <label for="catatan" class="block text-xs font-bold text-slate-600">Catatan (opsional)</label>
                <input id="catatan" type="text" name="catatan" maxlength="255" class="mt-1 w-full min-h-[44px] rounded-xl border-slate-300 text-sm">
            </div>
        </div>

        <div class="sticky bottom-0 z-20 -mx-4 sm:mx-0 px-4 py-3 bg-white border-t sm:border sm:rounded-2xl border-slate-200 flex gap-2 sm:justify-end">
            <a href="{{ $kategori ? route('admin.system_settings.show', ['category' => $kategori]) : route('admin.system_settings.index') }}"
               class="flex-1 sm:flex-none inline-flex items-center justify-center min-h-[44px] px-5 rounded-xl border border-slate-300 text-sm font-bold text-slate-700">Kembali</a>
            <button type="submit" class="flex-1 sm:flex-none min-h-[44px] px-5 rounded-xl bg-blue-600 text-sm font-bold text-white hover:bg-blue-700">Simpan</button>
        </div>
    </form>
@endsection
