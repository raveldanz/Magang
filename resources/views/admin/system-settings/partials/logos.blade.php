@php
    $statusClass = [
        'Aktif' => 'bg-emerald-50 text-emerald-700',
        'Terjadwal' => 'bg-amber-50 text-amber-700',
        'Berakhir' => 'bg-slate-100 text-slate-600',
        'Disembunyikan' => 'bg-slate-100 text-slate-500',
    ];
    $documentLabel = ['sertifikat' => 'Sertifikat dan transkrip (kop halaman 1)', 'transkrip' => 'Lampiran transkrip (kop halaman 2)'];
@endphp
<section class="mt-4 space-y-4" aria-labelledby="judul-logo-kop">
    <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-6">
        <h4 id="judul-logo-kop" class="text-base font-black text-slate-900">Logo kop</h4>
        <p class="mt-1 text-xs text-slate-500">
            Logo surat penerimaan diatur di
            <a href="{{ route('admin.agency_profile.edit') }}" class="font-bold text-blue-600 underline">Profil Instansi</a>.
        </p>
    </div>

    @foreach (['sertifikat', 'transkrip'] as $document)
        <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-6" x-data="{ tambah: false }">
            <h5 class="text-sm font-black text-slate-900">{{ $documentLabel[$document] }}</h5>

            <div class="mt-3 divide-y divide-slate-100">
                @forelse (($logos[$document] ?? []) as $index => $row)
                    <div class="py-3" x-data="{ edit: false }">
                        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-2">
                            <div class="flex items-start gap-3 min-w-0">
                                <img src="{{ $row['url'] }}" alt="{{ $row['alt'] }}" class="h-10 w-auto max-w-[96px] object-contain border border-slate-100 rounded-lg p-1">
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-slate-900 break-words">
                                        {{ $row['alt'] }}
                                        <span class="ml-1 text-[11px] font-bold rounded-full px-2 py-0.5 {{ $statusClass[$row['status']] ?? 'bg-slate-100 text-slate-600' }}">{{ $row['status'] }}</span>
                                        @if ($row['source'] === 'bawaan')
                                            <span class="ml-1 text-[11px] font-bold rounded-full px-2 py-0.5 bg-slate-100 text-slate-500">Bawaan</span>
                                        @endif
                                    </p>
                                    <p class="text-xs text-slate-500">
                                        Tinggi {{ $row['height_px'] }}px
                                        @if ($row['starts_on'])
                                            | Mulai {{ \Illuminate\Support\Carbon::parse($row['starts_on'])->format('d-m-Y') }}
                                        @endif
                                        @if ($row['ends_on'])
                                            | Berakhir {{ \Illuminate\Support\Carbon::parse($row['ends_on'])->format('d-m-Y') }}
                                        @endif
                                    </p>
                                </div>
                            </div>
                            @php
                                $ids = array_column($logos[$document], 'id');
                                $upIds = $ids; $downIds = $ids;
                                if ($index > 0) { [$upIds[$index - 1], $upIds[$index]] = [$upIds[$index], $upIds[$index - 1]]; }
                                if ($index < count($ids) - 1) { [$downIds[$index + 1], $downIds[$index]] = [$downIds[$index], $downIds[$index + 1]]; }
                            @endphp
                            <div class="flex flex-wrap gap-2 shrink-0">
                                <form method="POST" action="{{ route('admin.system_settings.logo_kop.urutan') }}">
                                    @csrf
                                    <input type="hidden" name="document" value="{{ $document }}">
                                    @foreach ($upIds as $id)
                                        <input type="hidden" name="ids[]" value="{{ $id }}">
                                    @endforeach
                                    <button type="submit" aria-label="Naikkan urutan" @disabled($index === 0) class="min-h-[44px] min-w-[44px] px-3 rounded-xl border border-slate-300 text-sm font-bold text-slate-700 disabled:opacity-40">&uarr;</button>
                                </form>
                                <form method="POST" action="{{ route('admin.system_settings.logo_kop.urutan') }}">
                                    @csrf
                                    <input type="hidden" name="document" value="{{ $document }}">
                                    @foreach ($downIds as $id)
                                        <input type="hidden" name="ids[]" value="{{ $id }}">
                                    @endforeach
                                    <button type="submit" aria-label="Turunkan urutan" @disabled($index === count($ids) - 1) class="min-h-[44px] min-w-[44px] px-3 rounded-xl border border-slate-300 text-sm font-bold text-slate-700 disabled:opacity-40">&darr;</button>
                                </form>
                                <button type="button" @click="edit = !edit" class="min-h-[44px] px-4 rounded-xl border border-slate-300 text-xs font-bold text-slate-700">Ubah</button>
                                @if ($row['source'] !== 'bawaan')
                                    <form method="POST" action="{{ route('admin.system_settings.logo_kop.destroy', $row['id']) }}" onsubmit="return confirm('Hapus logo ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="min-h-[44px] px-4 rounded-xl border border-rose-300 text-xs font-bold text-rose-700">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                        <div x-show="edit" x-cloak class="mt-3">
                            @include('admin.system-settings.partials.logo-form', ['row' => $row, 'document' => $document, 'formId' => 'logo-'.$row['id']])
                        </div>
                    </div>
                @empty
                    <p class="py-4 text-sm text-slate-500">Belum ada logo.</p>
                @endforelse
            </div>

            <div class="mt-3">
                <button type="button" @click="tambah = !tambah" class="min-h-[44px] px-4 rounded-xl border border-slate-300 text-xs font-bold text-slate-700">Tambah logo</button>
                <div x-show="tambah" x-cloak class="mt-3">
                    @include('admin.system-settings.partials.logo-form', ['row' => null, 'document' => $document, 'formId' => 'logo-baru-'.$document])
                </div>
            </div>
        </div>
    @endforeach
</section>
