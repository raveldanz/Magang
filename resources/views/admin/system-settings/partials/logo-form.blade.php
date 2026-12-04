@php
    $input = 'w-full min-h-[44px] rounded-xl border-slate-300 text-sm';
    $label = 'block text-xs font-bold text-slate-600';
    $action = $row
        ? route('admin.system_settings.logo_kop.update', $row['id'])
        : route('admin.system_settings.logo_kop.store');
@endphp
<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-3">
    @csrf
    @if ($row)
        @method('PUT')
    @endif
    <input type="hidden" name="document" value="{{ $document }}">

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div class="sm:col-span-2">
            <label for="{{ $formId }}-alt" class="{{ $label }}">Keterangan</label>
            <input id="{{ $formId }}-alt" type="text" name="alt" value="{{ old('alt', $row['alt'] ?? '') }}" maxlength="100" required class="{{ $input }}">
        </div>
        <div>
            <label for="{{ $formId }}-height" class="{{ $label }}">Tinggi (16-80px)</label>
            <input id="{{ $formId }}-height" type="number" name="height_px" min="16" max="80" value="{{ old('height_px', $row['height_px'] ?? 40) }}" required class="{{ $input }}">
        </div>
        <div>
            <label for="{{ $formId }}-image" class="{{ $label }}">Gambar (PNG, JPG, atau WEBP, maks. 2 MB)</label>
            <input id="{{ $formId }}-image" type="file" data-max-kb="2048" name="image" accept="image/png,image/jpeg,image/webp" {{ $row ? '' : 'required' }} class="mt-1 w-full min-h-[44px] text-sm">
            @if ($row && $row['source'] === 'unggahan')
                <p class="text-[11px] text-slate-500">Biarkan kosong untuk memakai gambar yang ada.</p>
            @elseif ($row && $row['source'] === 'bawaan')
                <p class="text-[11px] text-slate-500">Logo bawaan: gambar tidak dapat diganti di sini.</p>
            @endif
        </div>
        <div>
            <label for="{{ $formId }}-starts" class="{{ $label }}">Mulai tampil (opsional)</label>
            <input id="{{ $formId }}-starts" type="date" name="starts_on" value="{{ old('starts_on', $row['starts_on'] ?? '') }}" class="{{ $input }}">
        </div>
        <div>
            <label for="{{ $formId }}-ends" class="{{ $label }}">Berakhir tampil (opsional)</label>
            <input id="{{ $formId }}-ends" type="date" name="ends_on" value="{{ old('ends_on', $row['ends_on'] ?? '') }}" class="{{ $input }}">
        </div>
    </div>

    <fieldset class="flex flex-col sm:flex-row sm:gap-6">
        <label class="inline-flex items-center gap-3 min-h-[44px]">
            <input type="hidden" name="separator_before" value="0">
            <input type="checkbox" name="separator_before" value="1" @checked(old('separator_before', $row['separator_before'] ?? false)) class="w-6 h-6 rounded border-slate-300 text-blue-600">
            <span class="text-sm text-slate-700">Garis pemisah sebelum logo ini</span>
        </label>
        <label class="inline-flex items-center gap-3 min-h-[44px]">
            <input type="hidden" name="visible" value="0">
            <input type="checkbox" name="visible" value="1" @checked(old('visible', $row['visible'] ?? true)) class="w-6 h-6 rounded border-slate-300 text-blue-600">
            <span class="text-sm text-slate-700">Tampilkan</span>
        </label>
    </fieldset>

    <button type="submit" class="w-full sm:w-auto min-h-[44px] px-5 rounded-xl bg-blue-600 text-sm font-bold text-white hover:bg-blue-700">
        {{ $row ? 'Simpan perubahan' : 'Tambah logo' }}
    </button>
</form>
