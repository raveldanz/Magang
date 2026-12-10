@extends('admin.system-settings.layout')

@section('content')
    <div>
        <a href="{{ route('admin.system_settings.show', ['category' => 'keamanan', 'section' => 'akun']) }}"
           class="inline-flex items-center min-h-[44px] text-sm font-bold text-blue-600">Kembali ke Keamanan</a>
        <h3 class="text-lg font-black text-slate-900">Bersihkan data contoh</h3>
        <p class="text-xs text-slate-500">Hapus akun peserta, pembimbing kampus/sekolah, dan admin kampus buatan demo sebelum sistem dipakai sungguhan.</p>
    </div>

    @if (session('error'))
        <div role="alert" class="p-4 bg-rose-50 border-l-4 border-rose-500 text-rose-800 rounded-xl text-sm font-bold">{{ session('error') }}</div>
    @endif

    <section class="bg-amber-50 border border-amber-200 rounded-2xl p-4 sm:p-5 text-sm text-amber-900 space-y-2" aria-label="Pengaman">
        <p class="font-bold">Yang perlu diketahui sebelum menghapus</p>
        <ul class="list-disc pl-5 space-y-1 text-[13px] leading-relaxed">
            <li>Akun dinas (Super Admin, Admin Dinas, Atasan, Mentor) <strong>tidak pernah</strong> muncul di sini.</li>
            <li>Akun bertanda <strong>Dilindungi</strong> juga tidak muncul. Tandai akun asli sebagai Dilindungi di menu Pengguna bila ragu.</li>
            <li>Menghapus akun peserta ikut menghapus pengajuan, logbook, nilai, laporan, dan sertifikatnya.</li>
            <li>Cadangan database dibuat otomatis sebelum menghapus, jadi data masih bisa dipulihkan dari cadangan itu.</li>
        </ul>
    </section>

    <form method="GET" action="{{ route('admin.system_settings.sample_data.index') }}"
          class="bg-white border border-slate-200 rounded-2xl p-4 grid grid-cols-1 sm:grid-cols-4 gap-3" aria-label="Saring akun">
        <div>
            <label for="peran" class="block text-xs font-bold text-slate-700 mb-1">Peran</label>
            <select id="peran" name="peran" class="w-full min-h-[44px] rounded-xl border-slate-300 text-sm">
                <option value="">Semua peran</option>
                @foreach ($roleLabels as $value => $label)
                    <option value="{{ $value }}" @selected($filters['peran'] === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="kampus" class="block text-xs font-bold text-slate-700 mb-1">Kampus/sekolah</label>
            <select id="kampus" name="kampus" class="w-full min-h-[44px] rounded-xl border-slate-300 text-sm">
                <option value="">Semua kampus/sekolah</option>
                @foreach ($universities as $univ)
                    <option value="{{ $univ->id }}" @selected($filters['kampus'] === $univ->id)>{{ $univ->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="cari" class="block text-xs font-bold text-slate-700 mb-1">Nama atau email</label>
            <input id="cari" type="search" name="cari" value="{{ $filters['cari'] }}" placeholder="Contoh: @test.local"
                   class="w-full min-h-[44px] rounded-xl border-slate-300 text-sm">
        </div>
        <div class="flex items-end gap-2">
            <button type="submit" class="flex-1 min-h-[44px] px-4 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-bold">Terapkan</button>
            @if ($filters['peran'] || $filters['kampus'] || $filters['cari'])
                <a href="{{ route('admin.system_settings.sample_data.index') }}" class="min-h-[44px] inline-flex items-center px-3 rounded-xl border border-slate-300 text-sm font-bold text-slate-700">Reset</a>
            @endif
        </div>
    </form>

    @if ($users->total() === 0)
        <div class="bg-white border border-slate-200 rounded-2xl p-6 text-sm text-slate-600">
            {{ $totalCandidates === 0 ? 'Tidak ada akun contoh yang bisa dihapus. Semua akun yang tersisa adalah akun dinas atau akun Dilindungi.' : 'Tidak ada akun yang cocok dengan saringan ini.' }}
        </div>
    @else
        <form method="POST" action="{{ route('admin.system_settings.sample_data.preview') }}"
              x-data="{ picked: [], all: false, pageIds: @js($users->pluck('id')->map(fn ($id) => (string) $id)->values()) }"
              class="bg-white border border-slate-200 rounded-2xl" aria-label="Daftar akun contoh">
            @csrf
            <input type="hidden" name="peran" value="{{ $filters['peran'] }}">
            <input type="hidden" name="kampus" value="{{ $filters['kampus'] }}">
            <input type="hidden" name="cari" value="{{ $filters['cari'] }}">

            <div class="p-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex flex-col gap-2 text-sm text-slate-800">
                    <label class="inline-flex items-center gap-2 min-h-[32px]">
                        <input type="checkbox" class="rounded border-slate-300 text-rose-600"
                               :checked="pageIds.length && pageIds.every(id => picked.includes(id))"
                               @change="picked = $event.target.checked ? [...new Set([...picked, ...pageIds])] : picked.filter(id => !pageIds.includes(id))">
                        <span>Pilih semua di halaman ini ({{ $users->count() }})</span>
                    </label>
                    @if ($users->total() > $users->count())
                        <label class="inline-flex items-center gap-2 min-h-[32px]">
                            <input type="checkbox" name="semua" value="1" x-model="all" class="rounded border-slate-300 text-rose-600">
                            <span>Pilih <strong>semua {{ $users->total() }} akun</strong> hasil saringan</span>
                        </label>
                    @endif
                </div>
                <button type="submit" :disabled="!all && picked.length === 0"
                        class="w-full sm:w-auto min-h-[44px] px-5 rounded-xl bg-rose-600 hover:bg-rose-700 disabled:opacity-40 disabled:cursor-not-allowed text-white text-sm font-bold whitespace-nowrap">
                    <span x-text="all ? 'Lihat dampak ({{ $users->total() }} akun)' : 'Lihat dampak (' + picked.length + ' akun)'">Lihat dampak</span>
                </button>
            </div>

            <ul class="divide-y divide-slate-100">
                @foreach ($users as $u)
                    @php
                        $univ = $u->relationLoaded('university') ? $u->getRelation('university')?->name : null;
                        $univ = $univ ?: $u->getAttribute('university');
                        $group = collect(\App\Services\Accounts\SampleDataCleaner::ROLE_GROUPS)->search(fn ($roles) => in_array($u->role, $roles, true));
                    @endphp
                    <li>
                        <label class="flex items-start gap-3 p-4 hover:bg-slate-50 cursor-pointer">
                            <input type="checkbox" name="ids[]" value="{{ $u->id }}" x-model="picked" :disabled="all"
                                   class="mt-1 rounded border-slate-300 text-rose-600">
                            <span class="min-w-0 flex-1">
                                <span class="block text-sm font-bold text-slate-900 [overflow-wrap:anywhere]">{{ $u->name }}</span>
                                <span class="block text-xs text-slate-500 font-mono [overflow-wrap:anywhere]">{{ $u->email }}</span>
                                <span class="mt-1 flex flex-wrap gap-1.5 text-[11px]">
                                    <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 font-semibold">{{ $roleLabels[$group] ?? $u->role }}</span>
                                    @if ($univ)
                                        <span class="px-2 py-0.5 rounded-md bg-blue-50 text-blue-700 [overflow-wrap:anywhere]">{{ $univ }}</span>
                                    @endif
                                    @if ($u->studentProfile?->nim)
                                        <span class="px-2 py-0.5 rounded-md bg-slate-50 text-slate-600 font-mono">NIM/NIS {{ $u->studentProfile->nim }}</span>
                                    @endif
                                    @if ($u->applications_count > 0)
                                        <span class="px-2 py-0.5 rounded-md bg-amber-50 text-amber-800 font-semibold">{{ $u->applications_count }} pengajuan</span>
                                    @endif
                                </span>
                            </span>
                        </label>
                    </li>
                @endforeach
            </ul>

            @if ($users->hasPages())
                <div class="p-4 border-t border-slate-100">{{ $users->links() }}</div>
            @endif
        </form>
    @endif
@endsection
