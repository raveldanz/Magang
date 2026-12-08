@php
    $statusClass = [
        'Aktif' => 'bg-emerald-50 text-emerald-700',
        'Terjadwal' => 'bg-amber-50 text-amber-700',
        'Berakhir' => 'bg-slate-100 text-slate-600',
    ];
    $documentLabel = ['sertifikat' => 'Sertifikat dan transkrip', 'surat' => 'Surat penerimaan'];
@endphp
<section class="mt-4 space-y-4" aria-labelledby="judul-pejabat">
    <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-6">
        <h4 id="judul-pejabat" class="text-base font-black text-slate-900">Pejabat penandatangan</h4>
        <p class="mt-1 text-xs text-slate-500">
            Selama belum ada pejabat untuk dokumen ini, sertifikat memakai penandatangan dari
            <a href="{{ route('admin.certificates.index') }}" class="font-bold text-blue-600 underline">Tema Sertifikat</a>
            dan surat memakai
            <a href="{{ route('admin.agency_profile.edit') }}" class="font-bold text-blue-600 underline">Profil Instansi</a>.
        </p>

        <div class="mt-3 divide-y divide-slate-100">
            @forelse ($signatories as $row)
                <div class="py-3" x-data="{ edit: false }">
                    <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2">
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-slate-900 break-words">
                                {{ $row['name'] }}
                                <span class="ml-1 text-[11px] font-bold rounded-full px-2 py-0.5 {{ $statusClass[$row['status']] }}">{{ $row['status'] }}</span>
                                @if ($row['is_acting'])
                                    <span class="ml-1 text-[11px] font-bold rounded-full px-2 py-0.5 bg-blue-50 text-blue-700">Plt</span>
                                @endif
                            </p>
                            <p class="text-xs text-slate-600 break-words">{{ $row['position'] }}@if ($row['rank']), {{ $row['rank'] }}@endif</p>
                            <p class="text-xs text-slate-500">
                                {{ collect($row['documents'])->map(fn ($d) => $documentLabel[$d] ?? $d)->implode(', ') }}
                                | {{ $row['period'] }}
                            </p>
                            <p class="mt-1 text-xs">
                                @if ($row['has_signature'])
                                    <a href="{{ route('admin.system_settings.signatories.image', [$row['id'], 'tanda-tangan']) }}" target="_blank" rel="noopener" class="inline-flex items-center min-h-[44px] pr-3 font-bold text-blue-600 underline">Tanda tangan</a>
                                @else
                                    <span class="text-slate-400">Tanda tangan belum ada</span>
                                @endif
                                @if ($row['has_stamp'])
                                    <a href="{{ route('admin.system_settings.signatories.image', [$row['id'], 'stempel']) }}" target="_blank" rel="noopener" class="inline-flex items-center min-h-[44px] font-bold text-blue-600 underline">Stempel</a>
                                @else
                                    <span class="ml-2 text-slate-400">Stempel belum ada</span>
                                @endif
                            </p>
                        </div>
                        <div class="flex gap-2 shrink-0">
                            <button type="button" @click="edit = !edit" class="min-h-[44px] px-4 rounded-xl border border-slate-300 text-xs font-bold text-slate-700">Ubah</button>
                            <form method="POST" action="{{ route('admin.system_settings.signatories.destroy', $row['id']) }}" onsubmit="return confirm('Hapus pejabat ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="min-h-[44px] px-4 rounded-xl border border-rose-300 text-xs font-bold text-rose-700">Hapus</button>
                            </form>
                        </div>
                    </div>
                    <div x-show="edit" x-cloak class="mt-3">
                        @include('admin.system-settings.partials.signatory-form', ['row' => $row, 'formId' => 'pejabat-'.$row['id']])
                    </div>
                </div>
            @empty
                <p class="py-4 text-sm text-slate-500">Belum ada pejabat.</p>
            @endforelse
        </div>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-6">
        <h4 class="text-base font-black text-slate-900">Tambah pejabat</h4>
        <div class="mt-3">
            @include('admin.system-settings.partials.signatory-form', ['row' => null, 'formId' => 'pejabat-baru'])
        </div>
    </div>
</section>
