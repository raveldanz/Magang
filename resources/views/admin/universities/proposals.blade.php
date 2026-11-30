<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-black text-xl sm:text-2xl text-gray-900 tracking-tight">Usul Perubahan Data Direktori</h2>
                <p class="text-xs sm:text-sm text-gray-500 mt-1">
                    Data lokal baru berubah setelah usul diterima. Usul yang ditolak tidak diajukan lagi.
                </p>
            </div>
            <a href="{{ route('admin.universities.index') }}"
                class="inline-flex items-center justify-center px-4 py-2 min-h-[44px] sm:min-h-0 rounded-xl border border-slate-300 bg-white text-xs font-bold text-slate-700 hover:bg-slate-50">
                Kembali ke daftar
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            @if (session('success'))
                <div role="status" class="p-4 bg-emerald-50 border-l-4 border-emerald-500 rounded-r-xl text-emerald-900 text-sm font-medium">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div role="alert" class="p-4 bg-rose-50 border-l-4 border-rose-500 rounded-r-xl text-rose-900 text-sm font-medium">{{ $errors->first() }}</div>
            @endif

            <p class="rounded-2xl bg-amber-50 border border-amber-200 px-3.5 py-2.5 text-xs text-amber-900">
                Periksa usul nama satu per satu. Nama yang jauh berbeda bisa berarti NPSN pada data lama keliru, sehingga usul itu sebaiknya ditolak.
            </p>

            @if (session('error'))
                <div role="alert" class="p-4 bg-rose-50 border-l-4 border-rose-500 rounded-r-xl text-rose-900 text-sm font-medium">{{ session('error') }}</div>
            @endif

            <nav class="flex flex-wrap gap-2" aria-label="Jenis usul">
                @foreach (['' => 'Semua'] + $kinds as $key => $label)
                    <a href="{{ route('admin.universities.sync.proposals', $key === '' ? [] : ['kind' => $key]) }}"
                        @class([
                            'inline-flex items-center px-3 py-2 min-h-[44px] sm:min-h-0 rounded-xl text-xs font-bold border',
                            'bg-blue-600 border-blue-600 text-white' => (string) $kind === $key,
                            'bg-white border-slate-200 text-slate-700 hover:bg-slate-50' => (string) $kind !== $key,
                        ])>{{ $label }}</a>
                @endforeach
            </nav>

            {{-- Saringan: ribuan usul kampus baru (PDDikti) lebih mudah diputuskan per provinsi. --}}
            <form method="GET" action="{{ route('admin.universities.sync.proposals') }}"
                class="grid grid-cols-1 sm:grid-cols-[1fr_auto_auto] gap-2 bg-white rounded-2xl border border-slate-200 p-3">
                @if ($kind)
                    <input type="hidden" name="kind" value="{{ $kind }}">
                @endif
                <label class="sr-only" for="proposal-q">Cari nama atau kode</label>
                <input id="proposal-q" type="search" name="q" value="{{ $filters['q'] }}" placeholder="Cari nama atau kode…"
                    class="w-full min-h-[44px] sm:min-h-0 rounded-xl border-slate-300 text-sm">
                @if ($provinces->isNotEmpty() && in_array($kind, [null, \App\Models\InstitutionChangeProposal::KIND_NEW_COLLEGE], true))
                    <label class="sr-only" for="proposal-province">Provinsi kampus baru</label>
                    <select id="proposal-province" name="province" class="w-full min-h-[44px] sm:min-h-0 rounded-xl border-slate-300 text-sm">
                        <option value="">Semua provinsi</option>
                        @foreach ($provinces as $province)
                            <option value="{{ $province }}" @selected($filters['province'] === $province)>{{ $province }}</option>
                        @endforeach
                    </select>
                @endif
                <button type="submit" class="px-4 py-2 min-h-[44px] sm:min-h-0 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold">Saring</button>
            </form>

            @if ($matchingCount > 0)
                <form method="POST" action="{{ route('admin.universities.sync.decide_filtered') }}"
                    class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 rounded-2xl bg-slate-50 border border-slate-200 p-3"
                    x-data
                    x-on:submit="confirm($event.submitter?.value === 'accept'
                        ? 'Terima semua usul yang cocok dengan saringan ini (maks. 500 per klik)? Usul perubahan nama tidak ikut diterima.'
                        : 'Tolak semua usul yang cocok dengan saringan ini (maks. 500 per klik)? Usul yang ditolak tidak diajukan lagi.') || $event.preventDefault()">
                    @csrf
                    @foreach (array_filter($filters) as $field => $value)
                        <input type="hidden" name="{{ $field }}" value="{{ $value }}">
                    @endforeach
                    <p class="text-xs text-slate-700">
                        <strong class="text-slate-900">{{ number_format($matchingCount, 0, ',', '.') }} usul cocok</strong> dengan saringan.
                        Putuskan sekaligus, maks. 500 per klik.
                    </p>
                    <div class="grid grid-cols-2 sm:flex gap-2">
                        @if ($kind !== \App\Models\InstitutionChangeProposal::KIND_NAME)
                            <button type="submit" name="decision" value="accept"
                                class="px-4 py-2 min-h-[44px] sm:min-h-0 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold">Terima semua hasil</button>
                        @endif
                        <button type="submit" name="decision" value="reject"
                            class="px-4 py-2 min-h-[44px] sm:min-h-0 rounded-xl border border-rose-300 bg-white text-rose-700 hover:bg-rose-50 text-xs font-bold">Tolak semua hasil</button>
                    </div>
                </form>
            @endif

            @if ($proposals->isEmpty())
                <p class="bg-white rounded-3xl border border-slate-200 p-8 text-center text-sm text-slate-500">Tidak ada usul yang menunggu keputusan.</p>
            @else
                <form method="POST" action="{{ route('admin.universities.sync.decide') }}" class="space-y-3"
                    x-data="{
                        selected: 0,
                        count() { this.selected = this.$root.querySelectorAll('input[name=\'ids[]\']:checked').length; },
                        toggleAll(on) { this.$root.querySelectorAll('input[name=\'ids[]\']:not([data-manual])').forEach((box) => box.checked = on); this.count(); },
                    }"
                    x-on:change="count()">
                    @csrf
                    <div class="sticky top-2 z-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 bg-white rounded-2xl border border-slate-200 shadow-sm p-3">
                        <label class="inline-flex items-center gap-2 min-h-[44px] sm:min-h-0 text-xs font-bold text-slate-700">
                            <input type="checkbox" class="rounded border-slate-300 text-blue-600" x-on:change="toggleAll($event.target.checked)">
                            <span>Centang semua di halaman ini, kecuali perubahan nama (<span x-text="selected">0</span> dipilih)</span>
                        </label>
                        <div class="grid grid-cols-2 sm:flex gap-2">
                            <button type="submit" name="decision" value="accept" :disabled="selected === 0"
                                class="px-4 py-2 min-h-[44px] sm:min-h-0 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold disabled:opacity-50">Terima pilihan</button>
                            <button type="submit" name="decision" value="reject" :disabled="selected === 0"
                                class="px-4 py-2 min-h-[44px] sm:min-h-0 rounded-xl border border-rose-300 bg-white text-rose-700 hover:bg-rose-50 text-xs font-bold disabled:opacity-50">Tolak pilihan</button>
                        </div>
                    </div>

                    <ul class="space-y-2">
                        @foreach ($proposals as $proposal)
                            <li class="bg-white rounded-2xl border border-slate-200 p-3.5">
                                <label class="flex items-start gap-3 cursor-pointer">
                                    <input type="checkbox" name="ids[]" value="{{ $proposal->id }}" @if ($proposal->kind === \App\Models\InstitutionChangeProposal::KIND_NAME) data-manual="1" @endif class="mt-1 rounded border-slate-300 text-blue-600">
                                    <span class="min-w-0 flex-1 space-y-2 break-words">
                                        <span class="flex flex-wrap items-center gap-2">
                                            <span class="px-2 py-0.5 rounded text-[10px] font-extrabold bg-blue-50 text-blue-700 border border-blue-200">{{ $kinds[$proposal->kind] ?? $proposal->kind }}</span>
                                            @if ($proposal->university)
                                                <span class="text-xs font-bold text-slate-900">{{ $proposal->university->name }}</span>
                                                @if ($proposal->university->code)
                                                    <span class="text-[11px] font-mono text-slate-500">{{ $proposal->university->code }}</span>
                                                @endif
                                            @endif
                                        </span>
                                        <span class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                                            <span class="rounded-xl bg-slate-50 border border-slate-200 p-2.5">
                                                <span class="block text-[10px] font-bold uppercase text-slate-500">Sekarang</span>
                                                <span class="text-slate-700">{{ ($proposal->university ? ($proposal->kind === \App\Models\InstitutionChangeProposal::KIND_NAME ? $proposal->university->name : $proposal->university->address) : null) ?: 'Belum ada di database' }}</span>
                                            </span>
                                            <span class="rounded-xl bg-blue-50 border border-blue-200 p-2.5">
                                                <span class="block text-[10px] font-bold uppercase text-blue-700">Dari API</span>
                                                <span class="text-slate-900 font-semibold">{{ $proposal->proposed_value }}</span>
                                                @if ($proposal->kind === \App\Models\InstitutionChangeProposal::KIND_NEW_COLLEGE)
                                                    @php $meta = array_filter([$proposal->payload['official_code'] ?? null, $proposal->payload['state_province'] ?? null, $proposal->payload['province'] ?? null]); @endphp
                                                    @if ($meta)
                                                        <span class="block mt-0.5 text-[11px] text-slate-500">{{ implode(' · ', $meta) }}</span>
                                                    @endif
                                                @endif
                                            </span>
                                        </span>
                                    </span>
                                </label>
                            </li>
                        @endforeach
                    </ul>
                </form>

                {{ $proposals->links() }}
            @endif

            @if ($excludedCodes->isNotEmpty())
                <details class="bg-white rounded-2xl border border-slate-200 p-3.5">
                    <summary class="cursor-pointer min-h-[44px] sm:min-h-0 flex items-center text-sm font-bold text-slate-800">
                        Sekolah yang dihapus atau digabung ({{ $excludedCodes->count() }})
                    </summary>
                    <p class="mt-2 text-xs text-slate-600">
                        NPSN di bawah ini tidak diimpor ulang oleh sinkron. Pulihkan bila sekolahnya terhapus atau tergabung tidak sengaja.
                    </p>
                    <ul class="mt-3 divide-y divide-slate-100">
                        @foreach ($excludedCodes as $excluded)
                            <li class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 py-2.5">
                                <span class="min-w-0 break-words text-xs">
                                    <span class="font-mono font-bold text-slate-900">{{ $excluded->code }}</span>
                                    <span class="text-slate-700">{{ $excluded->name ?: 'Nama tidak tercatat' }}</span>
                                    @if ($excluded->created_at)
                                        <span class="block text-[11px] text-slate-500">Diblokir {{ \Illuminate\Support\Carbon::parse($excluded->created_at)->format('d/m/Y H:i') }}</span>
                                    @endif
                                </span>
                                <form method="POST" action="{{ route('admin.universities.sync.excluded.restore', $excluded->code) }}"
                                    x-data x-on:submit="confirm('Pulihkan NPSN {{ $excluded->code }}? Sekolah ini akan muncul lagi setelah sinkron berikutnya.') || $event.preventDefault()">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full sm:w-auto px-3 py-2 min-h-[44px] sm:min-h-0 rounded-xl border border-slate-300 bg-white text-xs font-bold text-slate-700 hover:bg-slate-50">Pulihkan</button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                </details>
            @endif
        </div>
    </div>
</x-app-layout>
