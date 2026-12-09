@php
    $input = 'w-full min-h-[44px] rounded-xl border-slate-300 text-sm';
    $label = 'block text-xs font-bold text-slate-600';
    $docs = $row['documents'] ?? ['sertifikat', 'surat'];
    $action = $row
        ? route('admin.system_settings.signatories.update', $row['id'])
        : route('admin.system_settings.signatories.store');
@endphp
<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-3">
    @csrf
    @if ($row)
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
            <label for="{{ $formId }}-name" class="{{ $label }}">Nama</label>
            <input id="{{ $formId }}-name" type="text" name="name" value="{{ old('name', $row['name'] ?? '') }}" maxlength="150" required class="{{ $input }}">
        </div>
        <div>
            <label for="{{ $formId }}-position" class="{{ $label }}">Jabatan</label>
            <input id="{{ $formId }}-position" type="text" name="position" value="{{ old('position', $row['position'] ?? '') }}" maxlength="150" required placeholder="Contoh: Kepala Dinas Perpustakaan dan Kearsipan" class="{{ $input }}">
        </div>
        <div>
            <label for="{{ $formId }}-rank" class="{{ $label }}">Pangkat (opsional)</label>
            <input id="{{ $formId }}-rank" type="text" name="rank" value="{{ old('rank', $row['rank'] ?? '') }}" maxlength="100" placeholder="Contoh: Pembina Utama Muda (IV/c)" class="{{ $input }}">
        </div>
        <div>
            <label for="{{ $formId }}-nip" class="{{ $label }}">NIP (opsional)</label>
            <input id="{{ $formId }}-nip" type="text" name="nip" value="{{ old('nip', $row['nip'] ?? '') }}" maxlength="50" class="{{ $input }}">
        </div>
        <div class="sm:col-span-2">
            <label for="{{ $formId }}-mandate" class="{{ $label }}">Teks atas nama (opsional)</label>
            <input id="{{ $formId }}-mandate" type="text" name="mandate_text" value="{{ old('mandate_text', $row['mandate_text'] ?? '') }}" maxlength="200" placeholder="Contoh: a.n. Kepala Dinas Perpustakaan dan Kearsipan Kota Surabaya" aria-describedby="{{ $formId }}-mandate-hint" class="{{ $input }}">
            <p id="{{ $formId }}-mandate-hint" class="mt-1 text-xs text-slate-500">Ditulis di atas jabatan. Isi dengan kalimat atas nama, bukan nama pejabat.</p>
        </div>
        <div>
            <label for="{{ $formId }}-starts" class="{{ $label }}">Mulai bertugas</label>
            <input id="{{ $formId }}-starts" type="date" name="starts_on" value="{{ old('starts_on', $row['starts_on'] ?? '') }}" required class="{{ $input }}">
        </div>
        <div>
            <label for="{{ $formId }}-ends" class="{{ $label }}">Berakhir (opsional)</label>
            <input id="{{ $formId }}-ends" type="date" name="ends_on" value="{{ old('ends_on', $row['ends_on'] ?? '') }}" class="{{ $input }}">
        </div>
    </div>

    <fieldset>
        <legend class="{{ $label }}">Berlaku untuk dokumen</legend>
        <div class="flex flex-col sm:flex-row sm:gap-6">
            <label class="inline-flex items-center gap-3 min-h-[44px]">
                <input type="checkbox" name="documents[]" value="sertifikat" @checked(in_array('sertifikat', old('documents', $docs), true)) class="w-6 h-6 rounded border-slate-300 text-blue-600">
                <span class="text-sm text-slate-700">Sertifikat dan transkrip</span>
            </label>
            <label class="inline-flex items-center gap-3 min-h-[44px]">
                <input type="checkbox" name="documents[]" value="surat" @checked(in_array('surat', old('documents', $docs), true)) class="w-6 h-6 rounded border-slate-300 text-blue-600">
                <span class="text-sm text-slate-700">Surat penerimaan</span>
            </label>
        </div>
    </fieldset>

    <label class="inline-flex items-center gap-3 min-h-[44px]">
        <input type="hidden" name="is_acting" value="0">
        <input type="checkbox" name="is_acting" value="1" @checked(old('is_acting', ! empty($row['is_acting']))) class="w-6 h-6 rounded border-slate-300 text-blue-600">
        <span class="text-sm text-slate-700">Pelaksana tugas (Plt)</span>
    </label>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
            <label for="{{ $formId }}-signature" class="{{ $label }}">Gambar tanda tangan (PNG atau JPG, maks. 1 MB)</label>
            <input id="{{ $formId }}-signature" type="file" data-max-kb="1024" name="signature" accept="image/png,image/jpeg" class="mt-1 w-full min-h-[44px] text-sm">
            @if ($row && $row['has_signature'])
                <p class="text-[11px] text-slate-500">Biarkan kosong untuk memakai gambar yang ada.</p>
            @endif
        </div>
        <div>
            <label for="{{ $formId }}-stamp" class="{{ $label }}">Gambar stempel (PNG atau JPG, maks. 1 MB)</label>
            <input id="{{ $formId }}-stamp" type="file" data-max-kb="1024" name="stamp" accept="image/png,image/jpeg" class="mt-1 w-full min-h-[44px] text-sm">
            @if ($row && $row['has_stamp'])
                <p class="text-[11px] text-slate-500">Biarkan kosong untuk memakai gambar yang ada.</p>
            @endif
        </div>
    </div>

    <button type="submit" class="w-full sm:w-auto min-h-[44px] px-5 rounded-xl bg-blue-600 text-sm font-bold text-white hover:bg-blue-700">
        {{ $row ? 'Simpan perubahan' : 'Tambah pejabat' }}
    </button>
</form>
