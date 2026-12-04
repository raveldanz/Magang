@props(['id', 'issued' => null])

@if ($issued)
    <div>
        <p class="text-xs font-semibold text-slate-700">Nomor Surat Balasan</p>
        <p class="mt-1 break-all font-mono text-sm text-slate-900">{{ $issued->letter_number }}</p>
        @if ($issued->letter_date)
            <p class="mt-1 text-xs text-slate-600">{{ \Illuminate\Support\Carbon::parse($issued->letter_date)->translatedFormat('d F Y') }}</p>
        @endif
    </div>
@else
    <fieldset class="space-y-3" x-data="{ issueDate: @js(old('letter_date', now()->toDateString())) }">
        @if (app(\App\Services\Documents\LetterNumberAllocator::class)->dispusipAutomatic())
            <p class="text-xs text-slate-600">Nomor surat diisi otomatis dari urutan register tahun yang dipilih saat persetujuan disimpan.</p>
        @else
        <div>
            <label for="{{ $id }}-sequence" class="block text-xs font-semibold text-slate-700">Urutan nomor surat</label>
            <div class="mt-1 flex flex-wrap items-center gap-x-1 gap-y-1 font-mono text-xs text-slate-700">
                <span>{{ \App\Services\Documents\LetterNumberAllocator::DISPUSIP_CLASSIFICATION }}/</span>
                <input id="{{ $id }}-sequence" name="letter_sequence" type="text" inputmode="numeric" maxlength="20"
                    value="{{ old('letter_sequence') }}" placeholder="001"
                    class="min-h-11 w-20 rounded-xl border-slate-300 px-2 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                <span>/{{ \App\Services\Documents\LetterNumberAllocator::DISPUSIP_AGENCY_CODE }}/<span x-text="issueDate ? issueDate.slice(0, 4) : '—'">{{ now()->year }}</span></span>
            </div>
            @error('letter_sequence')
                <p class="mt-1 text-xs text-rose-700">{{ $message }}</p>
            @enderror
        </div>
        @endif
        <div>
            <label for="{{ $id }}-date" class="block text-xs font-semibold text-slate-700">Tanggal terbit surat</label>
            <input id="{{ $id }}-date" name="letter_date" type="date" value="{{ old('letter_date', now()->toDateString()) }}" x-model="issueDate"
                class="mt-1 min-h-11 w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
            @error('letter_date')
                <p class="mt-1 text-xs text-rose-700">{{ $message }}</p>
            @enderror
        </div>
    </fieldset>
@endif
