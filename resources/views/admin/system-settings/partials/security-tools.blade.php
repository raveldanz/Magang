{{-- Panel tindakan kategori Keamanan: pembersihan berkas pribadi (I8) dan cadangan database (I9). --}}
<div x-show="tab === 'akun'" @if ($category['active'] !== 'akun') x-cloak @endif>
    <section id="akun-peran" class="mt-4 rounded-2xl border border-slate-200 bg-white p-4 sm:p-5 space-y-4 scroll-mt-24" aria-label="Akun dan peran">
        <div>
            <h4 class="text-sm font-bold text-slate-900">Akun dan peran</h4>
            <p class="text-xs text-slate-600 mt-1">Tambah akun per peran, lindungi akun penting, dan bersihkan data contoh sebelum sistem dipakai sungguhan.</p>
        </div>

        <div>
            <p class="text-xs font-bold text-slate-700 mb-2">Tambah akun baru</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                @foreach ([
                    'super_admin' => ['Super Admin', 'Pengelola seluruh sistem. Sebaiknya minimal dua akun.'],
                    'admin' => ['Admin Dinas', 'Mengelola pengajuan dan peserta di instansinya.'],
                    'supervisor' => ['Atasan', 'Pengesah akhir pengajuan dan sertifikat.'],
                    'mentor' => ['Mentor Lapangan', 'Membimbing peserta di bidang dinas.'],
                    'universitas' => ['Admin Kampus/Sekolah', 'Mengelola pembimbing dan peserta kampusnya.'],
                    'dosen' => ['Pembimbing Kampus/Sekolah', 'Dosen atau guru pembimbing peserta.'],
                ] as $role => [$label, $desc])
                    <a href="{{ route('admin.users.create', ['role' => $role, 'return_to' => route('admin.system_settings.show', ['category' => 'keamanan', 'section' => 'akun'])]) }}"
                       class="block rounded-xl border border-slate-200 p-3 hover:border-blue-300 hover:bg-blue-50/40 min-h-[44px]">
                        <span class="block text-sm font-bold text-slate-900">+ {{ $label }}</span>
                        <span class="block text-xs text-slate-500 mt-0.5">{{ $desc }}</span>
                    </a>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 border-t border-slate-100 pt-4">
            <a href="{{ route('admin.users.index', ['dilindungi' => 1]) }}" class="block rounded-xl border border-emerald-200 bg-emerald-50/50 p-3 hover:border-emerald-400 min-h-[44px]">
                <span class="block text-sm font-bold text-emerald-900">Akun Dilindungi ({{ $protectedCount }})</span>
                <span class="block text-xs text-emerald-800 mt-0.5">Akun bertanda Dilindungi tidak bisa dihapus, diubah perannya, dipindah instansi, atau dinonaktifkan. Pasang tandanya lewat tombol Lindungi di menu Pengguna.</span>
            </a>
            <a href="{{ route('admin.system_settings.sample_data.index') }}" class="block rounded-xl border border-rose-200 bg-rose-50/50 p-3 hover:border-rose-400 min-h-[44px]">
                <span class="block text-sm font-bold text-rose-900">Bersihkan data contoh ({{ $sampleCandidateCount }})</span>
                <span class="block text-xs text-rose-800 mt-0.5">Hapus akun peserta, pembimbing, dan admin kampus buatan demo. Akun dinas dan akun Dilindungi tidak ikut terhapus.</span>
            </a>
        </div>

        <p class="text-xs text-slate-500">
            Pengaman otomatis: Super Admin terakhir, serta Admin Dinas dan Atasan aktif terakhir di tiap instansi, tidak bisa dihapus atau diturunkan perannya.
        </p>
    </section>
</div>

<div x-show="tab === 'data-pribadi'" @if ($category['active'] !== 'data-pribadi') x-cloak @endif>
    <section class="mt-4 rounded-2xl border border-slate-200 bg-white p-4 sm:p-5 space-y-4" aria-label="Pembersihan berkas pribadi">
        <div>
            <h4 class="text-sm font-bold text-slate-900">Berkas yang melewati masa simpan</h4>
            <p class="text-xs text-slate-600 mt-1">
                Magang selesai sebelum {{ $retentionCutoff->translatedFormat('d F Y') }} (masa simpan {{ $retentionYears }} tahun):
                {{ $retentionSummary['applications'] }} pengajuan, {{ $retentionSummary['profiles'] }} profil peserta,
                dan {{ $retentionSummary['groups'] }} surat pengantar kelompok.
            </p>
        </div>

        @if ($retentionSummary['total'] === 0)
            <p class="text-sm text-slate-700">Tidak ada berkas pribadi yang perlu dibersihkan.</p>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full text-xs">
                    <thead>
                        <tr class="text-left text-slate-500 border-b border-slate-200">
                            <th class="py-2 pr-3 font-semibold">Peserta</th>
                            <th class="py-2 pr-3 font-semibold">Asal institusi</th>
                            <th class="py-2 pr-3 font-semibold">Selesai</th>
                            <th class="py-2 font-semibold">Berkas yang dihapus</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($retentionPreview as $row)
                            <tr class="border-b border-slate-100 align-top">
                                <td class="py-2 pr-3 text-slate-900 font-medium">{{ $row['name'] }}</td>
                                <td class="py-2 pr-3 text-slate-700">{{ $row['institution'] }}</td>
                                <td class="py-2 pr-3 text-slate-700 whitespace-nowrap">{{ $row['end_date'] ?? '-' }}</td>
                                <td class="py-2 text-slate-700">{{ implode(', ', $row['files']) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                @if ($retentionSummary['applications'] > count($retentionPreview))
                    <p class="text-xs text-slate-500 mt-2">Menampilkan {{ count($retentionPreview) }} dari {{ $retentionSummary['applications'] }} pengajuan.</p>
                @endif
            </div>

            @if ($retentionEnabled)
                <form method="POST" action="{{ route('admin.system_settings.security.purge_personal_files') }}" class="space-y-3 border-t border-slate-200 pt-4"
                    onsubmit="return confirm('Hapus berkas pribadi yang melewati masa simpan? Berkas tidak dapat dikembalikan.');">
                    @csrf
                    <label class="flex items-start gap-2 text-sm text-slate-800">
                        <input type="checkbox" name="konfirmasi" value="1" required class="mt-0.5 rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                        <span>Saya mengerti berkas yang dihapus tidak dapat dikembalikan. Data pengajuan, foto, laporan akhir, dan sertifikat tetap tersimpan.</span>
                    </label>
                    @error('konfirmasi')
                        <p class="text-xs text-rose-700">{{ $message }}</p>
                    @enderror
                    <button type="submit" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-sm font-bold">
                        Hapus {{ $retentionSummary['total'] }} kelompok berkas
                    </button>
                </form>
            @else
                <p class="text-xs text-amber-800 bg-amber-50 border border-amber-200 rounded-xl p-3">
                    Pembersihan belum diizinkan. Nyalakan "Izinkan pembersihan berkas pribadi lama" di atas, simpan, lalu kembali ke bagian ini.
                </p>
            @endif
        @endif
    </section>
</div>

<div x-show="tab === 'cadangan'" @if ($category['active'] !== 'cadangan') x-cloak @endif>
    <section class="mt-4 rounded-2xl border border-slate-200 bg-white p-4 sm:p-5 space-y-4" aria-label="Cadangan database">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h4 class="text-sm font-bold text-slate-900">Berkas cadangan</h4>
                <p class="text-xs text-slate-600 mt-1">
                    Cadangan terjadwal {{ $backupsEnabled ? 'menyala' : 'mati' }}. Berkas berisi seluruh data, termasuk data pribadi; unduh hanya untuk disimpan di tempat aman.
                </p>
            </div>
            <form method="POST" action="{{ route('admin.system_settings.security.backup_create') }}">
                @csrf
                <button type="submit" class="inline-flex items-center justify-center min-h-[44px] px-4 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-bold">
                    Buat cadangan sekarang
                </button>
            </form>
        </div>

        @if ($backups === [])
            <p class="text-sm text-slate-700">Belum ada berkas cadangan.</p>
        @else
            <ul class="divide-y divide-slate-100">
                @foreach ($backups as $backup)
                    <li class="py-2 flex flex-wrap items-center justify-between gap-2 text-sm">
                        <div class="min-w-0">
                            <p class="font-medium text-slate-900 break-all">{{ $backup['name'] }}</p>
                            <p class="text-xs text-slate-500">
                                {{ $backup['created_at']->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB
                                · {{ number_format($backup['size'] / 1024, 0, ',', '.') }} KB
                                · {{ $backup['automatic'] ? 'Terjadwal' : 'Manual' }}
                            </p>
                        </div>
                        <a href="{{ route('admin.system_settings.security.backup_download', $backup['name']) }}"
                            class="inline-flex items-center min-h-[44px] sm:min-h-0 text-blue-700 hover:text-blue-800 font-semibold underline">Unduh</a>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</div>
