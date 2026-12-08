<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl sm:text-2xl text-slate-800 leading-tight">
            {{ __('Logbook dan Aktivitas Magang') }}
        </h2>
        @if($placement)
        <a href="{{ route('student.logbook.index', array_merge(request()->except('page'), ['export' => 'csv'])) }}" class="inline-flex rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">Ekspor logbook (CSV)</a>
        @endif
    </x-slot>

    <div class="py-5 sm:py-8 lg:py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Flash Messages --}}
            @if (session('success'))
                <div class="p-4 bg-green-100 text-green-800 rounded-lg text-sm font-semibold flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if (session('warning'))
                <div class="p-4 bg-yellow-100 text-yellow-800 rounded-lg text-sm font-semibold flex items-center justify-between">
                    <span>{{ session('warning') }}</span>
                </div>
            @endif
            @if (session('error'))
                <div class="p-4 bg-red-100 text-red-800 rounded-lg text-sm font-semibold flex items-center justify-between">
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @php
                $appStatus = $application?->status;
                $lifecycle = $appStatus instanceof \App\Enums\ApplicationStatus ? strtoupper($appStatus->value) : strtoupper((string)($appStatus ?? 'NONE'));
            @endphp

            {{-- ========================================================================= --}}
            {{-- 1. ALERT BANNER SESUAI DYNAMIC LIFECYCLE                                  --}}
            {{-- ========================================================================= --}}

            @if (!$application || $lifecycle === 'NONE' || $lifecycle === 'DRAFT')
                <div class="bg-amber-50 border-l-4 border-amber-400 p-6 rounded-2xl shadow-xs">
                    <div class="flex items-start justify-between flex-wrap gap-4">
                        <div class="flex items-center gap-3">
                            <div>
                                <h4 class="font-bold text-amber-900 text-sm">Belum Ada Magang yang Berjalan</h4>
                                <p class="text-xs text-amber-700 mt-0.5">Anda belum mengajukan permohonan magang. Silakan lakukan pendaftaran magang terlebih dahulu untuk membuka fitur logbook.</p>
                            </div>
                        </div>
                        <a href="{{ route('student.application.create') }}" class="px-5 py-2.5 bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold rounded-xl transition shadow-xs shrink-0">
                            Ajukan Magang Sekarang 
                        </a>
                    </div>
                </div>

            @elseif (in_array($lifecycle, ['PENDING', 'SUBMITTED', 'WAITING_APPROVAL']))
                <div class="bg-amber-50 border-l-4 {{ $lifecycle === 'WAITING_APPROVAL' ? 'border-purple-500' : 'border-amber-400' }} p-6 rounded-2xl shadow-xs">
                    <div class="flex items-start justify-between flex-wrap gap-4">
                        <div class="flex items-start gap-3">
                            <div>
                                <h4 class="font-bold {{ $lifecycle === 'WAITING_APPROVAL' ? 'text-purple-900' : 'text-amber-900' }} text-sm sm:text-base">
                                    {{ $lifecycle === 'WAITING_APPROVAL' ? 'Pengajuan Menunggu Pengesahan (ACC) Atasan' : 'Pengajuan Magang Sedang Diverifikasi' }}
                                </h4>
                                <p class="text-xs sm:text-sm {{ $lifecycle === 'WAITING_APPROVAL' ? 'text-purple-700' : 'text-amber-700' }} mt-0.5">
                                    @if ($lifecycle === 'WAITING_APPROVAL')
                                        Berkas dan usulan mentor penempatan Anda telah diverifikasi oleh Admin. Saat ini pengajuan Anda sedang dalam tahap pengesahan akhir (ACC) oleh Atasan (Tim Kerja Umum dan Kepegawaian Dispusip Surabaya).
                                    @else
                                        Pengajuan magang Anda saat ini sedang dalam proses verifikasi dan seleksi oleh <strong>{{ $application->unit->agencyProfile->agency_name ?? 'Dinas Perpustakaan dan Kearsipan Kota Surabaya' }}</strong>.
                                    @endif
                                </p>
                            </div>
                        </div>
                        <span class="px-3 py-1 {{ $lifecycle === 'WAITING_APPROVAL' ? 'bg-purple-100 text-purple-900 border border-purple-300' : 'bg-amber-200 text-amber-900' }} text-xs font-black rounded-full uppercase tracking-wider">
                            Status: {{ $lifecycle === 'WAITING_APPROVAL' ? 'MENUNGGU ACC ATASAN' : $lifecycle }}
                        </span>
                    </div>
                </div>

                <!-- Status Alur dan Detail Pengajuan -->
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-100 shadow-sm space-y-6">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                        <div class="flex items-center gap-3">
                            <div>
                                <h3 class="font-black text-base text-gray-900">Alur Proses dan Informasi Pengajuan Magang</h3>
                            </div>
                        </div>
                        <a href="{{ route('dashboard') }}" class="text-xs font-bold text-blue-600 hover:text-blue-800">
                            Buka Dashboard Utama 
                        </a>
                    </div>

                    <!-- Progress Stepper Tracker -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="w-6 h-6 rounded-full bg-emerald-600 text-white text-xs font-bold flex items-center justify-center">✓</span>
                                <h4 class="font-bold text-xs text-emerald-900">Berkas Dikirim</h4>
                            </div>
                            <p class="text-[11px] text-emerald-700">Formulir, CV, dan Transkrip terkirim ke sistem.</p>
                        </div>
                        <div class="p-4 rounded-2xl {{ $lifecycle === 'WAITING_APPROVAL' ? 'bg-emerald-50 border border-emerald-200' : 'bg-amber-50 border-2 border-amber-400 shadow-xs' }} space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="w-6 h-6 rounded-full {{ $lifecycle === 'WAITING_APPROVAL' ? 'bg-emerald-600 text-white' : 'bg-amber-500 text-white animate-pulse' }} text-xs font-bold flex items-center justify-center">
                                    {{ $lifecycle === 'WAITING_APPROVAL' ? '✓' : '2' }}
                                </span>
                                <h4 class="font-bold text-xs {{ $lifecycle === 'WAITING_APPROVAL' ? 'text-emerald-900' : 'text-amber-900' }}">Verifikasi Admin</h4>
                            </div>
                            <p class="text-[11px] {{ $lifecycle === 'WAITING_APPROVAL' ? 'text-emerald-700' : 'text-amber-700' }}">Pemeriksaan berkas dan usulan mentor pembimbing.</p>
                        </div>
                        <div class="p-4 rounded-2xl {{ $lifecycle === 'WAITING_APPROVAL' ? 'bg-purple-50 border-2 border-purple-400 shadow-xs' : 'bg-slate-50 border border-slate-200 opacity-60' }} space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="w-6 h-6 rounded-full {{ $lifecycle === 'WAITING_APPROVAL' ? 'bg-purple-600 text-white animate-pulse' : 'bg-slate-300 text-slate-700' }} text-xs font-bold flex items-center justify-center">3</span>
                                <h4 class="font-bold text-xs {{ $lifecycle === 'WAITING_APPROVAL' ? 'text-purple-900' : 'text-slate-700' }}">Pengesahan Atasan</h4>
                            </div>
                            <p class="text-[11px] {{ $lifecycle === 'WAITING_APPROVAL' ? 'text-purple-700' : 'text-slate-500' }}">Persetujuan final / ACC Tim Kerja Dispusip.</p>
                        </div>
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 opacity-60 space-y-1">
                            <div class="flex items-center gap-2">
                                <span class="w-6 h-6 rounded-full bg-slate-300 text-slate-700 text-xs font-bold flex items-center justify-center">4</span>
                                <h4 class="font-bold text-xs text-slate-700">Logbook Harian</h4>
                            </div>
                            <p class="text-[11px] text-slate-500">Pengisian logbook harian dibuka saat masa magang aktif.</p>
                        </div>
                    </div>

                    {{-- Detail Pendaftaran Mahasiswa --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 text-xs pt-2">
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                            <span class="text-slate-400 uppercase font-semibold text-[10px] block mb-1">Instansi Penempatan</span>
                            <span class="font-bold text-slate-800 text-sm block">{{ $application->unit->agencyProfile->agency_name ?? 'Instansi Dinas' }}</span>
                            <span class="text-slate-500 text-xs mt-0.5 block">{{ $application->unit->name ?? '-' }}</span>
                        </div>
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                            <span class="text-slate-400 uppercase font-semibold text-[10px] block mb-1">Kampus / Sekolah</span>
                            <span class="font-bold text-slate-800 text-sm block">{{ Auth::user()->studentProfile->universitas ?? Auth::user()->university ?? '-' }}</span>
                            <span class="text-slate-500 text-xs mt-0.5 block">{{ Auth::user()->studentProfile->jurusan ?? '-' }}</span>
                        </div>
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                            <span class="text-slate-400 uppercase font-semibold text-[10px] block mb-1">Periode Magang Diajukan</span>
                            <span class="font-bold text-slate-800 text-xs block">{{ \Carbon\Carbon::parse($application->start_date)->translatedFormat('d M Y') }}</span>
                            <span class="text-slate-500 text-xs block">s/d {{ \Carbon\Carbon::parse($application->end_date)->translatedFormat('d M Y') }}</span>
                        </div>
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                            <span class="text-slate-400 uppercase font-semibold text-[10px] block mb-1">Tanggal Diajukan</span>
                            <span class="font-bold text-slate-800 text-xs block">{{ $application->created_at ? $application->created_at->translatedFormat('d F Y, H:i') : '-' }}</span>
                            <span class="text-amber-600 font-semibold text-[11px] block mt-1">Menunggu Keputusan</span>
                        </div>
                    </div>

                    <!-- Notice Information Box -->
                    <div class="p-4 rounded-2xl bg-blue-50/80 border border-blue-200 flex items-start gap-3">
                        <svg class="w-5 h-5 text-blue-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                        <div class="text-xs text-blue-900 space-y-1">
                            <p class="font-bold">Informasi Akses Logbook:</p>
                            <p class="text-blue-800 leading-relaxed">
                                Fitur pengisian <strong>Logbook Harian</strong> akan otomatis aktif dan terbuka untuk diisi setelah pengajuan magang Anda <strong>diterima (disetujui)</strong> oleh instansi penempatan dan masa magang dimulai. Anda dapat mengecek pembaruan status secara berkala di portal ini.
                            </p>
                        </div>
                    </div>
                </div>

            @elseif ($lifecycle === 'REJECTED')
                <div class="bg-rose-50 border-l-4 border-rose-500 p-6 rounded-2xl shadow-xs">
                    <div class="flex items-start justify-between flex-wrap gap-4">
                        <div class="flex items-start gap-3">
                            <div>
                                <h4 class="font-bold text-rose-900 text-sm">Pengajuan Magang Ditolak</h4>
                                <p class="text-xs text-rose-700 mt-0.5">
                                    Catatan Penolakan: <em>"{{ $application->rejection_reason ?? $application->rejection_note ?? 'Berkas / kualifikasi belum memenuhi kriteria kuota instansi.' }}"</em>
                                </p>
                            </div>
                        </div>
                        <a href="{{ route('student.application.create') }}" class="px-5 py-2.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold rounded-xl transition shadow-xs shrink-0">
                            Ajukan Ulang Magang 
                        </a>
                    </div>
                </div>

            @elseif ($lifecycle === 'ACCEPTED')
                <div class="bg-amber-50 border-l-4 border-amber-500 p-6 rounded-2xl shadow-xs">
                    <div class="flex items-start justify-between flex-wrap gap-4">
                        <div class="flex items-start gap-3">
                            <div>
                                <h4 class="font-bold text-amber-900 text-sm sm:text-base">
                                    Pengajuan Telah Disetujui (Menunggu Tanggal Mulai Magang)
                                </h4>
                                <p class="text-xs text-amber-700 mt-0.5">
                                    Pengajuan Anda sudah diterima. Logbook harian akan terbuka otomatis saat tanggal mulai magang pada tanggal <strong>{{ \Carbon\Carbon::parse($application->start_date)->translatedFormat('d F Y') }}</strong>.
                                </p>
                                @if ($requiresDpl && (!$placement || empty($placement->academic_advisor_id)))
                                    <p class="text-xs text-amber-700 mt-1 leading-relaxed">
                                        Pembimbing belum ditugaskan. Hal ini <strong>tidak menghambat</strong> pengisian logbook — validasi pembimbing akan menyusul setelah pembimbing ditetapkan kampus.
                                    </p>
                                @endif
                            </div>
                        </div>
                        
                        @if ($requiresDpl && (!$placement || empty($placement->academic_advisor_id)))
                            <a href="{{ route('dashboard') }}#change-advisor-box" class="px-5 py-2.5 bg-amber-600 hover:bg-amber-700 text-white text-xs font-bold rounded-xl transition shadow-xs shrink-0 flex items-center gap-2 cursor-pointer">
                                <span>Pilih Pembimbing di Dashboard </span>
                            </a>
                        @endif
                    </div>
                </div>

            @elseif ($lifecycle === 'COMPLETED')
                <div class="bg-emerald-50 border-l-4 border-emerald-500 p-6 rounded-2xl shadow-xs">
                    <div class="flex items-start justify-between flex-wrap gap-4">
                        <div class="flex items-start gap-3">
                            <div>
                                <h4 class="font-bold text-emerald-900 text-sm">Selamat! Anda Telah Menyelesaikan Magang</h4>
                                <p class="text-xs text-emerald-700 mt-0.5">
                                    Seluruh rangkaian kegiatan magang dan evaluasi telah selesai disetujui. Riwayat logbook kini tersimpan rapi dalam mode arsip.
                                </p>
                            </div>
                        </div>
                        @if ($placement && $application->isCertificateEligible())
                            <div class="flex items-center gap-2">
                                <a href="{{ route('student.certificate.download', $placement->id) }}" target="_blank" class="inline-flex items-center gap-1.5 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold rounded-xl transition shadow-xs cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    Unduh E-Sertifikat dan Nilai (PDF)
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

            @elseif ($lifecycle === 'RESIGNED')
                <div class="bg-slate-50 border-l-4 border-slate-500 p-6 rounded-2xl shadow-xs">
                    <div class="flex items-start justify-between flex-wrap gap-4">
                        <div class="flex items-start gap-3">
                            <div>
                                <h4 class="font-bold text-slate-900 text-sm sm:text-base">Status: Mengundurkan Diri</h4>
                                <p class="text-xs sm:text-sm text-slate-700 mt-0.5">
                                    Anda telah mengundurkan diri dari kegiatan magang ini. Akses pengisian logbook telah dinonaktifkan. Anda dapat membuat pengajuan baru jika ingin mendaftar kembali ke program magang.
                                </p>
                            </div>
                        </div>
                        <a href="{{ route('student.application.create') }}" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl transition shadow-xs shrink-0">
                            Buat Pengajuan Baru 
                        </a>
                    </div>
                </div>

            @endif

            {{-- ========================================================================= --}}
            {{-- 2. INFORMASI PENEMPATAN dan STATISTIK JIKA APPLICATION SUDAH ACCEPTED / SELESAI --}}
            {{-- ========================================================================= --}}
            @if ($application && in_array($lifecycle, ['ACTIVE', 'ACCEPTED', 'COMPLETED']))

                {{-- Masa magang sudah berakhir tetapi syarat kelulusan belum lengkap --}}
                @if ($application->isPastEndDate())
                    <div class="bg-rose-50 border-l-4 border-rose-500 p-4 rounded-2xl shadow-xs text-xs text-rose-900">
                        <p class="font-bold">Masa magang Anda telah berakhir {{ $application->daysPastEndDate() }} hari lalu.</p>
                        <p class="mt-0.5">Segera lengkapi laporan akhir dan pastikan penilaian pembimbing sudah masuk agar status kelulusan dan sertifikat dapat diterbitkan.
                            <a href="{{ route('student.final_report.index') }}" class="underline font-semibold">Buka Laporan Akhir</a></p>
                    </div>
                @endif

                {{-- Info non-blocking: pembimbing menyusul (mentor/DPL belum ditugaskan) --}}
                @if ($lifecycle === 'ACTIVE' && $placement && (!$placement->hasFieldMentor() || ($requiresDpl && !$placement->hasAcademicAdvisor())))
                    <div class="bg-amber-50 border-l-4 border-amber-500 p-4 rounded-2xl shadow-xs text-xs text-amber-900 space-y-1">
                        <p class="font-bold">Pembimbing Anda sedang dalam proses penugasan — logbook tetap dapat diisi.</p>
                        @unless ($placement->hasFieldMentor())
                            <p>&bull; Mentor Dinas belum ditunjuk: logbook Anda divalidasi sementara oleh <strong>Admin Dinas</strong> instansi penempatan.</p>
                        @endunless
                        @if ($requiresDpl && !$placement->hasAcademicAdvisor())
                            <p>&bull; Pembimbing belum ditugaskan kampus: validasi pembimbing akan dilakukan setelah pembimbing ditetapkan.
                                <a href="{{ route('dashboard') }}#change-advisor-box" class="underline font-semibold">Pilih Pembimbing di Dashboard</a> bila sudah mengetahui pembimbing Anda.</p>
                        @endif
                    </div>
                @endif

                {{-- Card 1: Informasi Penempatan Magang --}}
                <div class="bg-blue-600 rounded-2xl p-6 text-white shadow-lg">
                    <div class="flex items-center justify-between mb-4 border-b border-blue-500 pb-3">
                        <h3 class="text-base font-bold flex items-center gap-2">
                        Informasi Penempatan Magang
                        </h3>
                        <span class="text-xs font-bold px-3 py-1 bg-white/20 text-white rounded-full">
                            Status: {{ $lifecycle }}
                        </span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 text-xs">
                        <div class="p-3 bg-white/10 rounded-xl">
                            <p class="text-blue-200 uppercase tracking-wider mb-0.5">Instansi dan Unit Kerja</p>
                            <p class="font-bold text-sm text-white">{{ $application->unit->agencyProfile->agency_name ?? '-' }}</p>
                            <p class="text-blue-200 font-medium">{{ $application->unit->name ?? '-' }}</p>
                        </div>
                        <div class="p-3 bg-white/10 rounded-xl">
                            <p class="text-blue-200 uppercase tracking-wider mb-0.5">Mentor Lapangan Dinas</p>
                            <p class="font-bold text-sm text-white">{{ $placement?->mentor?->name ?? $placement?->pembimbing?->name ?? 'Belum Ditugaskan (divalidasi Admin Dinas)' }}</p>
                        </div>
                        <div class="p-3 bg-white/10 rounded-xl">
                            <p class="text-blue-200 uppercase tracking-wider mb-0.5">Pembimbing</p>
                            <p class="font-bold text-sm text-white">{{ $placement?->academicAdvisor?->name ?? 'Belum Ditugaskan' }}</p>
                        </div>
                        <div class="p-3 bg-white/10 rounded-xl">
                            <p class="text-blue-200 uppercase tracking-wider mb-0.5">Periode Magang</p>
                            <p class="font-bold text-sm text-white">{{ \Carbon\Carbon::parse($application->start_date)->translatedFormat('d M Y') }} s/d {{ \Carbon\Carbon::parse($application->end_date)->translatedFormat('d M Y') }}</p>
                        </div>
                    </div>
                </div>

                {{-- Card 2: 4 Kartu Statistik Logbook --}}
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="bg-white p-5 rounded-2xl shadow-xs border-l-4 border-blue-500">
                        <p class="text-xs text-gray-500 font-medium">Total Logbook</p>
                        <p class="text-3xl font-bold text-gray-800 mt-1">{{ $stats['total'] ?? 0 }}</p>
                    </div>
                    <div class="bg-white p-5 rounded-2xl shadow-xs border-l-4 border-emerald-500">
                        <p class="text-xs text-gray-500 font-bold tracking-wide">{{ \App\Enums\ReviewStatus::APPROVED->label() }}</p>
                        <p class="text-3xl font-bold text-emerald-600 mt-1">{{ $stats['approved'] ?? 0 }}</p>
                        <p class="text-[11px] text-gray-400 mt-0.5">{{ \App\Enums\ReviewStatus::APPROVED->description() }}</p>
                    </div>
                    <div class="bg-white p-5 rounded-2xl shadow-xs border-l-4 border-amber-500">
                        <p class="text-xs text-gray-500 font-bold tracking-wide">{{ \App\Enums\ReviewStatus::PENDING->label() }}</p>
                        <p class="text-3xl font-bold text-amber-500 mt-1">{{ $stats['pending'] ?? 0 }}</p>
                        <p class="text-[11px] text-gray-400 mt-0.5">{{ \App\Enums\ReviewStatus::PENDING->description() }}</p>
                    </div>
                    <div class="bg-white p-5 rounded-2xl shadow-xs border-l-4 border-rose-500">
                        <p class="text-xs text-gray-500 font-bold tracking-wide">{{ \App\Enums\ReviewStatus::REJECTED->label() }}</p>
                        <p class="text-3xl font-bold text-rose-600 mt-1">{{ $stats['rejected'] ?? 0 }}</p>
                        <p class="text-[11px] text-gray-400 mt-0.5">{{ \App\Enums\ReviewStatus::REJECTED->description() }}</p>
                    </div>
                </div>

                {{-- Card 3: Tabel Daftar Logbook Harian --}}
                <div class="bg-white rounded-2xl shadow-xs overflow-hidden border border-gray-200">
                    <div class="p-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 border-b border-gray-100">
                        <div>
                            <h3 class="text-base font-bold text-gray-800 flex items-center gap-2">
                                Daftar Logbook Harian
                            </h3>
                            <p class="text-xs text-gray-400 mt-0.5">Catatan aktivitas dan verifikasi dua arah (Mentor Dinas dan Pembimbing Kampus/Sekolah)</p>
                        </div>

                        {{-- Tombol Tambah Logbook (Hanya Tampil Jika Status ACTIVE) --}}
                        @if ($lifecycle === 'ACTIVE')
                            @if ($placement)
                                <a href="{{ route('student.logbook.create') }}" 
                                   class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold shadow-xs transition cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                    <span>Tambah Aktivitas Logbook</span>
                                </a>
                            @else
                                <button type="button" 
                                        disabled 
                                        title="Data penempatan magang Anda belum tersedia. Hubungi Admin Dinas."
                                        class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-slate-200 text-slate-400 border border-slate-300 rounded-xl text-xs font-bold cursor-not-allowed select-none shadow-none">
                                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                    </svg>
                                    <span>Tambah Aktivitas Logbook</span>
                                </button>
                            @endif
                        @elseif ($lifecycle === 'COMPLETED')
                            <span class="px-3 py-1.5 bg-emerald-50 text-emerald-700 text-xs font-bold rounded-xl border border-emerald-200">
                                Mode Arsip Magang Selesai
                            </span>
                        @else
                            <span class="px-3 py-1.5 bg-gray-100 text-gray-500 text-xs font-bold rounded-xl">
                                Logbook Terkunci
                            </span>
                        @endif
                    </div>

                    {{-- Desktop dan Tablet Table Layout --}}
                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-gray-100 text-xs font-semibold text-gray-500 bg-gray-50/50">
                                    <th class="p-4">No</th>
                                    <th class="p-4">Tanggal</th>
                                    <th class="p-4">Kegiatan</th>
                                    <th class="p-4">Lampiran</th>
                                    <th class="p-4 text-center">Status Mentor Dinas</th>
                                    <th class="p-4 text-center">Status Pembimbing</th>
                                    <th class="p-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm divide-y divide-gray-50">
                                @forelse ($logbooks as $index => $log)
                                    <tr class="hover:bg-gray-50/50 transition">
                                        <td class="p-4 text-gray-500">{{ $index + 1 }}</td>
                                        <td class="p-4 font-semibold text-gray-700 whitespace-nowrap">
                                            {{ \Carbon\Carbon::parse($log->date)->translatedFormat('d M Y') }}
                                        </td>
                                        <td class="p-4 text-gray-700 max-w-xs">
                                            <p class="font-medium text-slate-800">{{ Str::limit($log->activity, 120) }}</p>
                                            @if(!empty($log->feedback))
                                                <div class="mt-2 p-2 bg-amber-50 border border-amber-200 rounded-lg text-xs text-amber-800 flex items-start gap-1">
                                                    <span class="font-bold shrink-0">Catatan Mentor:</span>
                                                    <span>{{ $log->feedback }}</span>
                                                </div>
                                            @endif
                                            @if($requiresDpl && !empty($log->lecturer_feedback))
                                                <div class="mt-2 p-2 bg-blue-50 border border-blue-200 rounded-lg text-xs text-blue-800 flex items-start gap-1">
                                                    <span class="font-bold shrink-0">Catatan Pembimbing:</span>
                                                    <span>{{ $log->lecturer_feedback }}</span>
                                                </div>
                                            @endif
                                        </td>
                                        <td class="p-4">
                                            @if ($log->attachment)
                                                @php
                                                    $ext = pathinfo($log->attachment, PATHINFO_EXTENSION);
                                                    $isImg = in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'webp', 'gif']);
                                                @endphp
                                                <a href="{{ $log->attachment_url }}" 
                                                   @click.prevent="$dispatch('open-lightbox', { 
                                                       url: '{{ $log->attachment_url }}', 
                                                       isImage: {{ $isImg ? 'true' : 'false' }}, 
                                                       title: 'Lampiran Logbook: {{ \Carbon\Carbon::parse($log->date)->translatedFormat('d M Y') }}' 
                                                   })"
                                                   target="_blank" class="px-2.5 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 rounded-lg text-xs font-semibold inline-flex items-center gap-1 transition cursor-pointer">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                                    <span>Buka Lampiran</span>
                                                </a>
                                            @else
                                                <span class="text-gray-400 text-xs">-</span>
                                            @endif
                                        </td>
                                        <td class="p-4 text-center">
                                            <x-status-badge type="review" :status="$log->status" />
                                        </td>
                                        <td class="p-4 text-center">
                                            @if (!$requiresDpl)
                                                <span class="px-2.5 py-1 text-[11px] font-bold rounded-full bg-slate-100 text-slate-600 border border-slate-200" title="Kebijakan Penilaian 100% Instansi Dinas">
                                                    — Dilewati
                                                </span>
                                            @else
                                                <x-status-badge type="review" :status="$log->lecturer_status ?? 'pending'" />
                                            @endif
                                        </td>
                                        <td class="p-4 text-center">
                                            @if ($lifecycle === 'ACTIVE' && (strtolower($log->status) === 'pending' || strtolower($log->status) === 'rejected' || strtolower($log->lecturer_status ?? '') === 'rejected'))
                                                <div class="flex items-center justify-center gap-1.5">
                                                    <a href="{{ route('student.logbook.edit', $log->id) }}" class="inline-flex items-center justify-center px-3 py-1.5 text-xs font-medium rounded-lg border transition-all duration-150 bg-blue-50 border-blue-200 text-blue-600 hover:bg-blue-600 hover:text-white shadow-sm cursor-pointer active:scale-95">
                                                        Edit
                                                    </a>
                                                    <form action="{{ route('student.logbook.destroy', $log->id) }}" method="POST" class="inline-flex items-center m-0 p-0">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="button"
                                                                @click="$dispatch('open-delete-modal', {
                                                                    action: '{{ route('student.logbook.destroy', $log->id) }}',
                                                                    title: 'Hapus Catatan Logbook',
                                                                    name: @js('Logbook ' . \Carbon\Carbon::parse($log->date)->translatedFormat('d M Y')),
                                                                    desc: @js(\Illuminate\Support\Str::limit(strip_tags($log->activity ?? ''), 90))
                                                                })"
                                                                class="inline-flex items-center justify-center px-3 py-1.5 text-xs font-medium rounded-lg border transition-all duration-150 bg-rose-50 border-rose-200 text-rose-600 hover:bg-rose-600 hover:text-white shadow-sm cursor-pointer active:scale-95" title="Hapus Logbook">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                </div>
                                            @else
                                                <span class="text-gray-400 text-xs">—</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="p-8 text-center text-gray-400 text-xs">
                                            @if ($lifecycle === 'ACTIVE')
                                                Belum ada catatan logbook. Klik tombol <strong class="text-gray-700">"+ Tambah Aktivitas Logbook"</strong> untuk mulai mencatat.
                                            @else
                                                Belum ada catatan logbook yang tersimpan.
                                            @endif
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Dedicated Mobile Cards (< 768px) --}}
                    <div class="md:hidden divide-y divide-gray-100">
                        @forelse ($logbooks as $index => $log)
                            <div class="p-4 space-y-3 bg-white">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <span class="w-6 h-6 rounded-full bg-blue-50 text-blue-700 text-xs font-bold flex items-center justify-center border border-blue-100 shrink-0">
                                            {{ $index + 1 }}
                                        </span>
                                        <span class="font-bold text-xs text-slate-800">
                                            {{ \Carbon\Carbon::parse($log->date)->translatedFormat('d M Y') }}
                                        </span>
                                    </div>
                                    @if ($log->attachment)
                                        @php
                                            $ext = pathinfo($log->attachment, PATHINFO_EXTENSION);
                                            $isImg = in_array(strtolower($ext), ['jpg', 'jpeg', 'png', 'webp', 'gif']);
                                        @endphp
                                        <a href="{{ $log->attachment_url }}" 
                                           @click.prevent="$dispatch('open-lightbox', { 
                                               url: '{{ $log->attachment_url }}', 
                                               isImage: {{ $isImg ? 'true' : 'false' }}, 
                                               title: 'Lampiran Logbook: {{ \Carbon\Carbon::parse($log->date)->translatedFormat('d M Y') }}' 
                                           })"
                                           target="_blank" class="min-h-[44px] px-2.5 py-1 bg-blue-50 text-blue-700 text-[11px] font-bold rounded-lg border border-blue-100 flex items-center gap-1 cursor-pointer">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                            <span>Lampiran</span>
                                        </a>
                                    @endif
                                </div>

                                <p class="break-words text-sm text-slate-700 leading-relaxed bg-slate-50 p-3 rounded-xl border border-slate-100">
                                    {{ $log->activity }}
                                </p>
                                @if(!empty($log->feedback))
                                    <div class="p-2 bg-amber-50 border border-amber-200 rounded-lg text-xs text-amber-800 flex items-start gap-1">
                                        <span class="font-bold shrink-0">Catatan Mentor:</span>
                                        <span class="min-w-0 break-words">{{ $log->feedback }}</span>
                                    </div>
                                @endif
                                @if($requiresDpl && !empty($log->lecturer_feedback))
                                    <div class="p-2 bg-blue-50 border border-blue-200 rounded-lg text-xs text-blue-800 flex items-start gap-1">
                                        <span class="font-bold shrink-0">Catatan Pembimbing:</span>
                                        <span class="min-w-0 break-words">{{ $log->lecturer_feedback }}</span>
                                    </div>
                                @endif

                                <div class="grid grid-cols-2 gap-2 text-[11px]">
                                    <div class="p-2 rounded-xl bg-slate-50 border border-slate-100">
                                        <span class="text-slate-400 block text-[10px] font-semibold uppercase">Mentor Dinas:</span>
                                        <x-status-badge type="review" :status="$log->status" class="mt-1" />
                                    </div>
                                    <div class="p-2 rounded-xl bg-slate-50 border border-slate-100">
                                        <span class="text-slate-400 block text-[10px] font-semibold uppercase">Pembimbing:</span>
                                        @if (!$requiresDpl)
                                            <span class="font-bold text-slate-500 mt-0.5 inline-block">Dilewati</span>
                                        @else
                                            <x-status-badge type="review" :status="$log->lecturer_status ?? 'pending'" class="mt-1" />
                                        @endif
                                    </div>
                                </div>

                                @if ($lifecycle === 'ACTIVE' && (strtolower($log->status) === 'pending' || strtolower($log->status) === 'rejected' || strtolower($log->lecturer_status ?? '') === 'rejected'))
                                    <div class="flex items-center gap-2 pt-1">
                                        <a href="{{ route('student.logbook.edit', $log->id) }}" class="min-h-[44px] flex-1 inline-flex items-center justify-center gap-1.5 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-xs transition">
                                            <span>Edit Logbook</span>
                                        </a>
                                        <form action="{{ route('student.logbook.destroy', $log->id) }}" method="POST" class="shrink-0">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button"
                                                    @click="$dispatch('open-delete-modal', {
                                                        action: '{{ route('student.logbook.destroy', $log->id) }}',
                                                        title: 'Hapus Catatan Logbook',
                                                        name: @js('Logbook ' . \Carbon\Carbon::parse($log->date)->translatedFormat('d M Y')),
                                                        desc: @js(\Illuminate\Support\Str::limit(strip_tags($log->activity ?? ''), 90))
                                                    })"
                                                    class="min-h-[44px] px-3.5 py-2.5 bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 rounded-xl text-xs font-bold transition cursor-pointer">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        @empty
                            <div class="p-6 text-center text-gray-400 text-xs">
                                @if ($lifecycle === 'ACTIVE')
                                    Belum ada catatan logbook. Klik tombol <strong class="text-gray-700">"+ Tambah Aktivitas Logbook"</strong> untuk mulai mencatat.
                                @else
                                    Belum ada catatan logbook yang tersimpan.
                                @endif
                            </div>
                        @endforelse
                    </div>
                </div>

            @endif

        </div>
    </div>

    <!-- Lightbox Image Viewer Modal (Diperbaiki: deteksi gambar akurat dan pas proporsi tanpa scrollbar) -->
    <div x-data="{ openLightbox: false, lightboxUrl: '', lightboxTitle: '', isImage: true }"
         @open-lightbox.window="openLightbox = true; lightboxUrl = $event.detail.url; isImage = $event.detail.isImage; lightboxTitle = $event.detail.title || 'Lampiran Dokumen Logbook'">
        <div x-show="openLightbox" x-cloak class="fixed inset-0 z-[9999] overflow-y-auto">
            <div class="fixed inset-0 bg-slate-900/80 backdrop-blur-xs transition-opacity" @click="openLightbox = false"></div>
            <div class="flex min-h-full items-center justify-center p-4">
                <div class="relative transform overflow-hidden rounded-3xl bg-white shadow-2xl transition-all max-w-2xl w-full p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <h3 class="text-sm font-bold text-slate-800 truncate pr-4" x-text="lightboxTitle"></h3>
                        <button type="button" @click="openLightbox = false" class="text-slate-400 hover:text-slate-600 text-base p-1 cursor-pointer">✕</button>
                    </div>

                    <div class="bg-slate-950 rounded-2xl overflow-hidden flex items-center justify-center p-2 min-h-[250px] max-h-[70vh]">
                        <!-- Tampilan Gambar -->
                        <template x-if="isImage">
                            <img :src="lightboxUrl" alt="Preview Lampiran" class="max-h-[65vh] max-w-full w-auto h-auto object-contain rounded-xl shadow-md">
                        </template>

                        <!-- Tampilan Non-Gambar (PDF / Dokumen) -->
                        <template x-if="!isImage">
                            <iframe :src="lightboxUrl" class="w-full h-[60vh] rounded-xl border-0"></iframe>
                        </template>
                    </div>

                    <div class="flex justify-end gap-2 pt-1">
                        <a :href="lightboxUrl" target="_blank" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold transition">Buka di Tab Baru</a>
                        <button type="button" @click="openLightbox = false" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-bold transition">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>