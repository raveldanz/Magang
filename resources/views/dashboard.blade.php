<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-xl sm:text-2xl text-slate-800 leading-tight">
            {{ __('Dashboard Peserta Magang') }}
        </h2>
    </x-slot>

    <div class="py-8"
        x-data="{ openNewDosenModal: false, showCredentialModal: {{ session('new_advisor_credential') ? 'true' : 'false' }}, copied: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Flash Success Message -->
            @if (session('success'))
                <div class="p-4 bg-emerald-50 border-l-4 border-emerald-500 rounded-r-2xl shadow-xs flex items-center justify-between text-emerald-900 text-sm font-medium">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ session('success') }}</span>
                    </div>
                </div>
            @endif

            @php
                $profile = Auth::user()?->studentProfile;
                $application = $application ?? ($profile ? App\Models\Application::where('user_id', Auth::id())->latest()->first() : null);
                $rawSt = $application?->statusValue() ?? 'none';
                $rawAppSt = $rawSt;
                $placement = $application ? $application->placement : null;
                $eval = optional($placement)->evaluation;
                $finalReport = optional($placement)->finalreport ?? optional($placement)->finalReport;
                $mentor = $placement ? ($placement->mentor ?? $placement->pembimbing) : null;
                $academicAdvisor = $placement ? ($placement->academicAdvisor ?? $placement->dosen) : null;
                $dplEnabled = \App\Support\EvaluationPolicy::dplEnabled();
                $logbooksCount = $placement ? ($placement->logbooks ? $placement->logbooks->count() : 0) : 0;

                $targetDays = 30;
                if ($application && $application->start_date && $application->end_date) {
                    try {
                        $start = \Carbon\Carbon::parse($application->start_date);
                        $end = \Carbon\Carbon::parse($application->end_date);
                        $diff = $start->diffInDaysFiltered(function (\Carbon\Carbon $date) {
                            return !$date->isWeekend();
                        }, $end);
                        if ($diff > 0) {
                            $targetDays = (int) $diff;
                        }
                    } catch (\Exception $e) {
                        $targetDays = 30;
                    }
                }

                $appStatusVal = $application ? ($application->status instanceof \BackedEnum ? $application->status->value : $application->status) : null;
                $rawSt = strtolower($appStatusVal ?? '');

                $finalReportStatusVal = $finalReport ? ($finalReport->status instanceof \BackedEnum ? $finalReport->status->value : $finalReport->status) : null;
                $rawFinalSt = strtolower($finalReportStatusVal ?? '');

                // Certificate Gate (Application::certificateBlockers): evaluasi mentor lengkap + laporan ACC
                // + logbook terisi + status COMPLETED + ACC Atasan. Tombol unduh hanya aktif bila daftar blocker kosong.
                $certificateBlockers = $application ? $application->certificateBlockers() : ['Belum ada pengajuan magang.'];
                $certRecord = $placement?->certificate;
                if ($certRecord && $certRecord->approval_status !== 'approved') {
                    $certificateBlockers[] = 'Sertifikat magang telah diajukan dan sedang dalam proses pengesahan (ACC) oleh Atasan (Tim Kerja Umum dan Kepegawaian Dispusip).';
                }
                // Sertifikat baru bisa dibuka setelah diterbitkan Admin Dinas (aturan yang sama dengan Student\CertificateController).
                if ($application && $certificateBlockers === [] && ! $certRecord) {
                    $certificateBlockers[] = 'Sertifikat magang belum diterbitkan oleh Admin Dinas. Setelah diterbitkan, sertifikat masih perlu disahkan (ACC) oleh Atasan sebelum dapat dibuka.';
                }
                $isPassed = $application && $certificateBlockers === [];

                // Alasan sertifikat ditahan + cara mengatasinya, setelah masa magang berakhir.
                $internshipEnded = $rawSt === 'completed'
                    || ($rawSt === 'active' && $application?->end_date && \Carbon\Carbon::parse($application->end_date)->startOfDay()->isPast());
                $certificateHoldGuide = ($application && ! $certRecord && $internshipEnded) ? $application->certificateHoldGuide() : [];

                // Nama status untuk banner: kode sistem standar (sama di semua role)
                $appStatusLabel = $application
                    ? (\App\Enums\ApplicationStatus::resolve($rawSt)?->label() ?? strtoupper($rawSt))
                    : 'Registrasi Akun';

                $logbookBlocker = $application?->completionLogbookBlocker();
                $reportRequired = $application?->completionReportRequired() ?? true;
                $reportReady = $rawFinalSt === 'approved' || (!$reportRequired && in_array($rawSt, ['accepted', 'active', 'completed'], true));
                $stepCount = 0;
                if (!empty($profile?->nim)) $stepCount++;
                if (!empty($application) && !in_array($rawSt, ['resigned', 'rejected'])) $stepCount++;
                if ($application && in_array($rawSt, ['accepted', 'active', 'completed'])) $stepCount++;
                if ($dplEnabled && !empty($academicAdvisor) && !in_array($rawSt, ['resigned', 'rejected'])) $stepCount++;
                if ($application && $logbookBlocker === null) $stepCount++;
                if ($reportReady) $stepCount++;
                if ($isPassed) $stepCount++;
                $totalSteps = $dplEnabled ? 7 : 6;
                $progressPercent = round(($stepCount / $totalSteps) * 100);
            @endphp

            <section class="ui-card mb-4 space-y-3 md:hidden" aria-labelledby="student-next-heading">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h3 id="student-next-heading" class="ui-h3">Status Magang</h3>
                    @if ($application)
                        <x-status-badge :status="$application->status" />
                    @endif
                </div>
                @if ($application)
                    <p class="ui-body">{{ $rawSt === 'waiting_approval' ? 'Menunggu pengesahan akhir' : (\App\Enums\ApplicationStatus::resolve($rawSt)?->description('mahasiswa') ?? $appStatusLabel) }}</p>
                @endif
                @php
                    $nextStep = match (true) {
                        empty($profile?->nim) => ['Lengkapi profil', route('student.profile.edit')],
                        !$application || in_array($rawSt, ['draft', 'pending', 'waiting_approval', 'rejected', 'resigned'], true)
                            => ['Buka pengajuan', route('student.application.create')],
                        $rawSt === 'active' => ['Buka logbook', route('student.logbook.index')],
                        $rawSt === 'completed' => ['Lihat laporan dan sertifikat', route('student.final_report.index')],
                        default => ['Lihat detail pengajuan', route('student.application.create')],
                    };
                @endphp
                <a class="btn-primary w-full min-h-[44px] justify-center" href="{{ $nextStep[1] }}">{{ $nextStep[0] }}</a>
            </section>

            <!-- 1. EXECUTIVE CIVIC BANNER -->
            <div x-data="{ showDetailModal: false }" class="space-y-6">
                <div class="rounded-2xl p-6 sm:p-8 text-white shadow-sm relative overflow-hidden bg-gradient-to-r from-blue-700 via-blue-800 to-indigo-900 border border-blue-900">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-center relative z-10">
                        
                        <!-- Sisi Kiri: Teks dan Info -->
                        <div class="lg:col-span-8 space-y-4">
                            <div class="space-y-1.5">
                                <span class="hidden md:inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold tracking-wide bg-white/10 text-blue-100 border border-white/15">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                    Status: {{ $appStatusLabel }}
                                </span>
                                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white leading-tight">
                                    Selamat Datang, {{ Auth::user()->name }}!
                                </h1>
                                <p class="hidden md:block text-xs sm:text-sm leading-relaxed text-blue-100/90 max-w-xl">
                                    Portal Terpadu Pelaksanaan Magang dan Praktik Kerja Lapangan Dinas Perpustakaan dan Kearsipan Kota Surabaya
                                </p>
                            </div>

                            <!-- Executive Info Chips (Desktop Only: Sharp Rectangular Badges, Zero Circles) -->
                            <div class="hidden md:flex flex-wrap items-center gap-2 text-xs">
                                <div class="px-3 py-1.5 rounded-md font-medium flex items-center gap-1.5 bg-white/10 border border-white/20 text-white">
                                    <span class="text-blue-200">{{ $profile?->education_level ? $profile->identityNumberLabel() : 'NIM/NIS' }}:</span>
                                    <strong class="font-mono text-white">{{ $profile->nim ?? 'Belum Diisi' }}</strong>
                                </div>
                                <div class="px-3 py-1.5 rounded-md font-medium flex items-center gap-1.5 bg-white/10 border border-white/20 text-white">
                                    <span class="text-blue-200">Logbook:</span>
                                    <strong class="text-amber-300">{{ $logbooksCount }} Entri Tercatat</strong>
                                </div>
                                @if($academicAdvisor)
                                    <div class="px-3 py-1.5 rounded-md font-medium flex items-center gap-1.5 bg-white/10 border border-white/20 text-white">
                                        <span class="text-blue-200">Pembimbing:</span>
                                        <strong class="text-white [overflow-wrap:anywhere] max-w-[200px]">{{ $academicAdvisor->name }}</strong>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Sisi Kanan: Progress Bar Ramping -->
                        <div class="lg:col-span-4 w-full p-4 rounded-xl bg-white/10 border border-white/20 space-y-3">
                            <div class="flex items-center justify-between text-xs text-white">
                                <span class="text-blue-200">Institusi</span>
                                <span class="font-bold [overflow-wrap:anywhere] max-w-[150px] text-right" title="{{ $univName ?? $profile->universitas ?? 'Kampus/Sekolah' }}">
                                    {{ $univName ?? $profile->universitas ?? 'Kampus/Sekolah' }}
                                </span>
                            </div>

                            <div class="space-y-1.5 pt-2 border-t border-white/15">
                                <div class="flex items-center justify-between text-xs font-bold text-white">
                                    <span>Progres Tahapan Magang</span>
                                    <span class="text-amber-300 font-mono">{{ $progressPercent }}%</span>
                                </div>
                                <div class="w-full bg-black/20 rounded-full h-1.5 overflow-hidden">
                                    <div class="h-1.5 bg-emerald-400 rounded-full transition-all duration-500" style="width: {{ $progressPercent }}%;"></div>
                                </div>
                                <div class="pt-1 flex items-center justify-between text-[11px]">
                                    <span class="text-blue-200/90">{{ $stepCount }} dari {{ $totalSteps }} Tahap</span>
                                    <button type="button" @click="showDetailModal = true" class="min-h-[44px] md:min-h-0 font-bold text-white hover:text-amber-300 underline transition cursor-pointer">
                                        Lihat Detail
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- MODAL: RINCIAN KELENGKAPAN BERKAS MAGANG -->
                <div x-show="showDetailModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto"
                    aria-labelledby="modal-title" role="dialog" aria-modal="true">
                    @php
                        $isAccepted = !empty($application) && in_array($rawSt, ['accepted', 'active', 'completed'], true);
                        $canProceed = $isAccepted && (! $dplEnabled || !empty($academicAdvisor));
                    @endphp
                    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
                        <div x-show="showDetailModal" x-transition:enter="ease-out duration-200"
                            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                            x-transition:leave="ease-in duration-150" x-transition:leave-start="opacity-100"
                            x-transition:leave-end="opacity-0" @click="showDetailModal = false"
                            class="fixed inset-0 bg-slate-900/60 transition-opacity"></div>

                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                        <div x-show="showDetailModal" x-transition:enter="ease-out duration-200"
                            x-transition:enter-start="opacity-0 translate-y-4 sm:scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                            x-transition:leave="ease-in duration-150"
                            x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                            x-transition:leave-end="opacity-0 translate-y-4 sm:scale-95"
                            class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full border border-slate-200">

                            <!-- Header Modal -->
                            <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                                <div>
                                    <h3 class="text-sm font-bold text-slate-800" id="modal-title">
                                        Rincian Tahapan Magang
                                    </h3>
                                    <p class="text-xs text-slate-500 mt-0.5">
                                        {{ $stepCount }} dari {{ $totalSteps }} tahap telah terpenuhi ({{ $progressPercent }}%)
                                    </p>
                                </div>
                                <button type="button" @click="showDetailModal = false"
                                    class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg border border-slate-200 hover:bg-white transition cursor-pointer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>

                            <!-- List Status dan Kekurangan -->
                            <div class="p-6 divide-y divide-slate-100 text-xs max-h-[70vh] overflow-y-auto space-y-1">

                                <!-- Box Arahan Langkah Selanjutnya -->
                                <div class="pb-3">
                                    <div class="p-3.5 bg-blue-50 border border-blue-200 rounded-xl flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                        <div class="space-y-0.5">
                                            <span class="text-[11px] font-bold uppercase tracking-wider text-blue-800 block">
                                                Arahan Tahapan Anda Saat Ini:
                                            </span>
                                            <p class="text-slate-700 leading-relaxed font-medium">
                                                @if(empty($profile?->nim))
                                                    Lengkapi biodata dan NIM / NIS terlebih dahulu.
                                                @elseif(!$application)
                                                    Anda belum mengajukan magang. Silakan buat permohonan magang untuk memulai program magang.
                                                @elseif(in_array($rawSt, ['resigned', 'rejected'], true))
                                                    {{ $rawSt === 'rejected' ? 'Pengajuan magang Anda sebelumnya ditolak.' : 'Anda telah mengundurkan diri dari magang sebelumnya.' }}
                                                    Silakan buat permohonan magang baru untuk melanjutkan program magang.
                                                @elseif($rawSt === 'waiting_approval')
                                                    Berkas dan usulan penempatan Anda telah diverifikasi oleh Admin. Saat ini pengajuan Anda sedang dalam tahap pengesahan akhir (ACC) oleh Atasan (Tim Kerja Umum dan Kepegawaian Dispusip).
                                                @elseif(!in_array($rawSt, ['accepted', 'active', 'completed'], true))
                                                    Menunggu verifikasi dan persetujuan dari instansi dinas terkait.
                                                @elseif($isPassed)
                                                    Selamat! Seluruh kewajiban telah terpenuhi. E-Sertifikat resmi siap diunduh.
                                                @elseif($rawSt === 'completed' && $certificateHoldGuide !== [])
                                                    Magang Anda telah selesai, tetapi E-Sertifikat masih ditahan. Lihat alasan dan cara mengatasinya di bawah.
                                                @elseif($rawSt === 'completed')
                                                    Magang Anda telah selesai. E-Sertifikat dapat dibuka setelah syarat berikut terpenuhi:
                                                    {{ implode(' ', $certificateBlockers) }}
                                                @elseif($dplEnabled && !$academicAdvisor)
                                                    Pengajuan diterima! Silakan <strong>pilih Pembimbing</strong> dari perguruan tinggi Anda.
                                                @elseif($logbookBlocker)
                                                    {{ $logbookBlocker }}
                                                @elseif(!$reportReady)
                                                    Laporan akhir perlu diunggah dan disetujui sebelum magang selesai.
                                                @else
                                                    E-Sertifikat akan terbit setelah syarat berikut terpenuhi:
                                                    {{ implode(' ', $certificateBlockers) }}
                                                @endif
                                            </p>
                                        </div>

                                        <div class="shrink-0">
                                            @if(empty($profile?->nim))
                                                <a href="{{ route('student.profile.edit') }}"
                                                    class="px-3.5 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition inline-block">
                                                    Lengkapi Profil
                                                </a>
                                            @elseif(!$application || in_array($rawSt, ['resigned', 'rejected']))
                                                <a href="{{ route('student.application.create') }}"
                                                    class="px-3.5 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition inline-block">
                                                    Daftar Magang
                                                </a>
                                            @elseif($rawSt === 'waiting_approval')
                                                <span class="px-3 py-1 rounded-lg bg-purple-100 text-purple-800 text-xs font-bold border border-purple-200 inline-block">
                                                    Menunggu ACC Atasan
                                                </span>
                                            @elseif(!in_array($rawSt, ['accepted', 'active', 'completed']))
                                                <span class="px-3 py-1 rounded-lg bg-amber-100 text-amber-800 text-xs font-bold border border-amber-200 inline-block">
                                                    Dalam Peninjauan
                                                </span>
                                            @elseif($isPassed)
                                                <a href="{{ route('student.certificate.show', $application->id) }}" target="_blank"
                                                    class="px-3.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition inline-block">
                                                    Unduh Sertifikat
                                                </a>
                                            @elseif($rawSt === 'completed')
                                                <span class="px-3 py-1 rounded-lg bg-amber-100 text-amber-800 text-xs font-bold border border-amber-200 inline-block">
                                                    Menunggu Sertifikat
                                                </span>
                                            @elseif($dplEnabled && !$academicAdvisor)
                                                <a href="#change-advisor-box" @click="showDetailModal = false"
                                                    class="px-3.5 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition inline-block">
                                                    Pilih Pembimbing
                                                </a>
                                            @elseif($logbookBlocker)
                                                <a href="{{ route('student.logbook.create') }}"
                                                    class="px-3.5 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition inline-block">
                                                    + Isi Logbook
                                                </a>
                                            @elseif(!$reportReady)
                                                <a href="{{ route('student.final_report.index') }}"
                                                    class="px-3.5 py-1.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold transition inline-block">
                                                    Unggah Laporan
                                                </a>
                                            @else
                                                <span title="{{ implode(' ', $certificateBlockers) }}"
                                                    class="px-3 py-1 rounded-lg bg-amber-100 text-amber-800 text-xs font-bold border border-amber-200 inline-block cursor-help">
                                                    Menunggu Nilai dan Kelulusan
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                    @if ($certificateHoldGuide !== [])
                                        <div class="mt-3">
                                            @include('student.partials.certificate-hold-guide', ['guide' => $certificateHoldGuide])
                                        </div>
                                    @endif
                                </div>

                                <!-- 1. Profil -->
                                <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div>
                                        <div class="font-bold text-slate-800">1. Biodata dan NIM/NIS Peserta Magang</div>
                                    </div>
                                    <div class="shrink-0">
                                        @if(!empty($profile?->nim))
                                            <span
                                                class="px-2.5 py-1 rounded-md font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 inline-block">
                                                Lengkap
                                            </span>
                                        @else
                                            <a href="{{ route('student.profile.edit') }}"
                                                class="px-3 py-1.5 rounded-md font-bold bg-blue-600 hover:bg-blue-700 text-white shadow-xs transition inline-block">
                                                Lengkapi Profil
                                            </a>
                                        @endif
                                    </div>
                                </div>

                                <!-- 2. Unit Penempatan -->
                                <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div>
                                        <div class="font-bold text-slate-800">2. Penempatan Instansi dan Unit Kerja</div>
                                    </div>
                                    <div class="shrink-0">
                                        @if($application && in_array($rawSt, ['accepted', 'active', 'completed'], true))
                                            <span class="px-2.5 py-1 rounded-md font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 inline-block">
                                                Diterima
                                            </span>
                                        @elseif($application && in_array($rawSt, ['resigned', 'rejected'], true))
                                            <a href="{{ route('student.application.create') }}"
                                                class="px-3 py-1.5 rounded-md font-bold bg-blue-600 hover:bg-blue-700 text-white shadow-xs transition inline-block">
                                                Buat Pengajuan Baru
                                            </a>
                                        @elseif($application)
                                            @if($rawSt === 'waiting_approval')
                                                <span class="px-2.5 py-1 rounded-md font-bold bg-purple-50 text-purple-700 border border-purple-200 inline-block">
                                                    Menunggu ACC Atasan
                                                </span>
                                            @else
                                                <span class="px-2.5 py-1 rounded-md font-bold bg-amber-50 text-amber-700 border border-amber-200 inline-block">
                                                    Menunggu Verifikasi Dinas
                                                </span>
                                            @endif
                                        @else
                                            <a href="{{ route('student.application.create') }}"
                                                class="px-3 py-1.5 rounded-md font-bold bg-blue-600 hover:bg-blue-700 text-white shadow-xs transition inline-block">
                                                Pilih Unit
                                            </a>
                                        @endif
                                    </div>
                                </div>

                                <!-- 3. Pembimbing -->
                                @if ($dplEnabled)
                                <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div>
                                        <div class="font-bold text-slate-800">3. Pembimbing</div>
                                    </div>
                                    <div class="shrink-0">
                                        @if($academicAdvisor)
                                            <span
                                                class="px-2.5 py-1 rounded-md font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 inline-block">
                                                Terdaftar
                                            </span>
                                        @elseif($isAccepted)
                                            <a href="#change-advisor-box" @click="showDetailModal = false; const box = document.getElementById('change-advisor-box'); if (box) { box.classList.remove('hidden'); box.scrollIntoView({behavior: 'smooth'}); }"
                                                class="px-3 py-1.5 rounded-md font-bold bg-blue-600 hover:bg-blue-700 text-white shadow-xs transition inline-block">
                                                Pilih Pembimbing
                                            </a>
                                        @else
                                            <button type="button" disabled
                                                class="px-3 py-1.5 rounded-md font-bold bg-slate-100 text-slate-400 border border-slate-200 cursor-not-allowed select-none inline-flex items-center gap-1 shadow-none"
                                                title="Lengkapi verifikasi pengajuan dan pilih pembimbing terlebih dahulu">
                                                <span>Pilih Pembimbing</span>
                                            </button>
                                        @endif
                                    </div>
                                </div>

                                @endif
                                <!-- Logbook Kegiatan Harian -->
                                <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div>
                                        <div class="font-bold text-slate-800">{{ $dplEnabled ? 4 : 3 }}. Logbook Kegiatan Harian</div>
                                        <div class="text-slate-500 mt-0.5">
                                             Status: <strong>{{ $logbooksCount }} hari terisi</strong>
                                        </div>
                                    </div>
                                    <div class="shrink-0 flex items-center gap-2">
                                        @if ($canProceed)
                                            <a href="{{ route('student.logbook.create') }}"
                                                class="px-3 py-1.5 rounded-md font-bold bg-blue-600 hover:bg-blue-700 text-white shadow-xs transition inline-flex items-center gap-1">
                                                <span>+ Isi Logbook</span>
                                            </a>
                                            <a href="{{ route('student.logbook.index') }}"
                                                class="px-3 py-1.5 rounded-md font-bold bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-300 transition inline-block">
                                                Lihat Riwayat
                                            </a>
                                        @else
                                            <button type="button" disabled
                                                class="px-3 py-1.5 rounded-md font-bold bg-slate-100 text-slate-400 border border-slate-200 cursor-not-allowed select-none inline-flex items-center gap-1 shadow-none"
                                                title="Lengkapi verifikasi pengajuan dan pilih pembimbing terlebih dahulu">
                                                <span>+ Isi Logbook</span>
                                            </button>
                                            <button type="button" disabled
                                                class="px-3 py-1.5 rounded-md font-bold bg-slate-100 text-slate-400 border border-slate-200 cursor-not-allowed select-none inline-block shadow-none"
                                                title="Lengkapi verifikasi pengajuan dan pilih pembimbing terlebih dahulu">
                                                Lihat Riwayat
                                            </button>
                                        @endif
                                    </div>
                                </div>

                                <!-- 5. Laporan Akhir Ilmiah Magang -->
                                <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div>
                                        <div class="font-bold text-slate-800">{{ $dplEnabled ? 5 : 4 }}. Laporan Akhir Ilmiah Magang</div>
                                        <div class="text-slate-500 mt-0.5">{{ $reportRequired ? 'Dokumen pertanggungjawaban kegiatan magang' : 'Opsional untuk kelulusan' }}</div>
                                    </div>
                                    <div class="shrink-0">
                                        @if (!$canProceed)
                                            <button type="button" disabled
                                                class="px-3 py-1.5 rounded-md font-bold bg-slate-100 text-slate-400 border border-slate-200 cursor-not-allowed select-none inline-flex items-center gap-1 shadow-none"
                                                title="Lengkapi verifikasi pengajuan dan pilih pembimbing terlebih dahulu">
                                                <span>Unggah Laporan</span>
                                            </button>
                                        @elseif ($finalReport && $rawFinalSt === 'approved')
                                            <span
                                                class="px-2.5 py-1 rounded-md font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 inline-block">
                                                Disetujui
                                            </span>
                                        @elseif ($finalReport)
                                            <a href="{{ route('student.final_report.index') }}"
                                                class="px-3 py-1.5 rounded-md font-bold bg-amber-100 hover:bg-amber-200 text-amber-900 border border-amber-300 transition inline-block">
                                                Cek Status Review
                                            </a>
                                        @else
                                            <a href="{{ route('student.final_report.index') }}"
                                                class="px-3 py-1.5 rounded-md font-bold bg-blue-600 hover:bg-blue-700 text-white shadow-xs transition inline-block">
                                                Unggah Laporan
                                            </a>
                                        @endif
                                    </div>
                                </div>

                                <!-- 6. Nilai dan Sertifikat -->
                                <div class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div>
                                        <div class="font-bold text-slate-800">{{ $dplEnabled ? 6 : 5 }}. Nilai Kelulusan dan E-Sertifikat Resmi</div>
                                    </div>
                                    <div class="shrink-0">
                                        @if($isPassed)
                                            <a href="{{ route('student.certificate.show', $application->id) }}"
                                                target="_blank"
                                                class="px-3.5 py-1.5 rounded-md font-bold bg-emerald-600 hover:bg-emerald-700 text-white shadow-xs transition inline-block">
                                                Unduh E-Sertifikat
                                            </a>
                                        @else
                                            <button type="button" disabled
                                                class="px-3 py-1.5 rounded-md font-bold bg-slate-100 text-slate-400 border border-slate-200 cursor-not-allowed select-none inline-flex items-center gap-1 shadow-none"
                                                title="Sertifikat belum dapat diunduh: {{ implode(' ', $certificateBlockers) }}">
                                                <span>Unduh E-Sertifikat</span>
                                            </button>
                                        @endif
                                    </div>
                                </div>

                            </div>

                            <!-- Footer Modal (Rapi dan Selaras) -->
                            <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200 flex justify-end">
                                <button type="button" @click="showDetailModal = false"
                                    class="px-5 py-2 bg-white border border-slate-300 text-slate-700 text-xs font-bold rounded-xl hover:bg-slate-100 hover:text-slate-900 transition shadow-xs cursor-pointer">
                                    Tutup
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

                <!-- 2. BANNER KELULUSAN RESMI dan UNDUH E-SERTIFIKAT (TEMA EMERALD-SURABAYA BLUE SOLID) -->
                @if ($isPassed)
                    <div class="rounded-3xl p-6 sm:p-8 text-white shadow-xl space-y-6 relative overflow-hidden"
                        style="background: linear-gradient(135deg, #065f46 0%, #047857 50%, #1e3a8a 100%) !important; color: #ffffff !important;">
                        <div class="grid grid-cols-1 md:grid-cols-12 items-center gap-6">
                            <div class="md:col-span-8 flex items-start space-x-4">
                                <div class="space-y-1">
                                    <h2 class="text-xl sm:text-2xl font-black" style="color: #ffffff !important;">
                                        Selamat, {{ Auth::user()->name }}! Anda Telah Lulus Magang
                                    </h2>
                                    <p class="text-xs sm:text-sm max-w-2xl leading-relaxed"
                                        style="color: #d1fae5 !important;">
                                        Seluruh kewajiban logbook harian, laporan akhir ilmiah, dan evaluasi instansi dinas
                                        serta bimbingan akademik pembimbing telah lengkap. E-Sertifikat resmi kelulusan
                                        telah
                                        diterbitkan.
                                    </p>
                                </div>
                            </div>

                            <div class="md:col-span-4 flex justify-start md:justify-end">
                                <a href="{{ route('student.certificate.show', $application->id) }}" target="_blank"
                                    class="w-full md:w-auto inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-2xl shadow-xl transition transform hover:scale-105 active:scale-95 cursor-pointer font-black text-xs sm:text-sm"
                                    style="background-color: #ffffff !important; color: #065f46 !important; border: 2px solid #ffffff !important;">
                                    <span>Cetak Sertifikat Resmi</span>
                                </a>
                            </div>
                        </div>

                        <!-- Rekapitulasi Nilai Transparan -->
                        @if($eval)
                            @php
                                $nilaiDinas = $eval->nilai_pembimbing ?? round((($eval->nilai_disiplin ?? 0) + ($eval->nilai_kinerja ?? 0) + ($eval->nilai_laporan ?? 0)) / 3, 1);
                                $nilaiDosen = $eval->nilai_dosen_calculated ?? ($eval->nilai_akademik ?? 0);
                                $nilaiAkhir = $eval->nilai_akhir;
                                $grade = $eval->grade_calculated ?? ($eval->grade ?? ($nilaiAkhir >= 85 ? 'A' : ($nilaiAkhir >= 70 ? 'B' : 'C')));
                            @endphp
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-4 border-t text-center"
                                style="border-top-color: rgba(255, 255, 255, 0.2) !important;">
                                <div class="p-3.5 rounded-2xl"
                                    style="background-color: rgba(255, 255, 255, 0.15) !important; border: 1px solid rgba(255, 255, 255, 0.25) !important;">
                                    <span class="text-[10px] font-bold uppercase tracking-wider block"
                                        style="color: #a7f3d0 !important;">Nilai Dinas</span>
                                    <p class="text-xl sm:text-2xl font-black mt-1" style="color: #ffffff !important;">
                                        {{ $nilaiDinas }}/100
                                    </p>
                                </div>
                                <div class="p-3.5 rounded-2xl"
                                    style="background-color: rgba(255, 255, 255, 0.15) !important; border: 1px solid rgba(255, 255, 255, 0.25) !important;">
                                    <span class="text-[10px] font-bold uppercase tracking-wider block"
                                        style="color: #a7f3d0 !important;">Nilai Pembimbing</span>
                                    <p class="text-xl sm:text-2xl font-black mt-1" style="color: #ffffff !important;">
                                        {{ $nilaiDosen }}/100
                                    </p>
                                </div>
                                <div class="p-3.5 rounded-2xl"
                                    style="background-color: rgba(255, 255, 255, 0.2) !important; border: 1px solid rgba(255, 255, 255, 0.35) !important;">
                                    <span class="text-[10px] font-bold uppercase tracking-wider block"
                                        style="color: #fde047 !important;">Nilai Akhir Total</span>
                                    <p class="text-xl sm:text-2xl font-black mt-1" style="color: #fde047 !important;">
                                        {{ $nilaiAkhir }}
                                    </p>
                                </div>
                                <div class="p-3.5 rounded-2xl"
                                    style="background-color: rgba(255, 255, 255, 0.2) !important; border: 1px solid rgba(255, 255, 255, 0.35) !important;">
                                    <span class="text-[10px] font-bold uppercase tracking-wider block"
                                        style="color: #fde047 !important;">Grade Kelulusan</span>
                                    <p class="text-xl sm:text-2xl font-black mt-1" style="color: #ffffff !important;">
                                        {{ $grade }}
                                    </p>
                                </div>
                            </div>
                        @endif
                    </div>
                @endif

            @if ($dplEnabled)
                @include('student.partials.new_dosen_modals')
            @endif

                <!-- ==================================================== -->
                <!-- 4 dan 5. DESKTOP VIEW: STATUS CARDS dan DETAIL PENEMPATAN -->
                <!-- ==================================================== -->
                @php
                    $rawAppSt = $rawSt;
                @endphp
                <div class="hidden md:block space-y-6">

                    <!-- STATUS CARD GRID (3 KARTU INFORMASI UTAMA: STATUS, DOSEN, MENTOR - DESKTOP) -->
                    <div class="grid grid-cols-3 gap-6">

                        <!-- Card 1: Status Magang (Desktop) -->
                        <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 flex flex-col justify-between">
                            <div>
                                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Status Magang</p>
                                <div class="mt-2">
                                    @if ($application)
                                        <div class="flex items-center gap-2">
                                            <x-status-badge :status="$application->status" />
                                        </div>
                                        <p class="text-xs text-slate-500 mt-2 font-medium line-clamp-2">
                                            {{ $application->unit->name ?? $application->unit->agencyProfile->agency_name ?? 'Program Magang' }}
                                        </p>
                                    @else
                                        <p class="text-base font-bold text-slate-800">Belum Mengajukan</p>
                                        <p class="text-xs text-slate-400 mt-1">Belum ada pengajuan magang aktif.</p>
                                    @endif
                                </div>
                            </div>
                            <div class="mt-4 pt-2 border-t border-slate-50 flex items-center justify-between">
                                @if ($application && in_array($rawAppSt, ['accepted', 'active', 'completed'], true))
                                    <a href="{{ route('student.application.letter', $application->id) }}" target="_blank"
                                        class="text-xs font-bold text-blue-600 hover:text-blue-800 inline-flex items-center gap-1">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                        <span>Surat Balasan</span>
                                    </a>
                                @elseif (!$application)
                                    <a href="{{ route('student.application.create') }}" class="text-xs font-bold text-blue-600 hover:text-blue-800 inline-flex items-center gap-1">
                                        <span>Buat Pengajuan</span>
                                    </a>
                                @elseif ($rawAppSt === 'rejected')
                                    <a href="{{ route('student.application.create') }}" class="text-xs font-bold text-rose-600 hover:text-rose-800 inline-flex items-center gap-1">
                                        <span>{{ $application->group_id ? 'Perbaiki Berkas dan Kembali ke Kelompok' : 'Ajukan Magang Baru' }}</span>
                                    </a>
                                @elseif ($rawAppSt === 'resigned')
                                    <a href="{{ route('student.application.create') }}" class="text-xs font-bold text-blue-600 hover:text-blue-800 inline-flex items-center gap-1">
                                        <span>Daftar Magang Baru</span>
                                    </a>
                                @elseif ($rawAppSt === 'waiting_approval')
                                    <span class="text-[11px] text-purple-700 font-semibold">Menunggu ACC Atasan</span>
                                @else
                                    <span class="text-[11px] text-amber-600 font-semibold">Dalam proses verifikasi</span>
                                @endif
                            </div>
                        </div>

                        <!-- Card 2: Pembimbing (Desktop) -->
                        <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between">
                                    <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Pembimbing</p>
                                    @if ($academicAdvisor)
                                        <span class="px-2.5 py-0.5 text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-full">
                                            Terpilih
                                        </span>
                                    @elseif ($dplEnabled && $application && in_array($rawAppSt, ['accepted', 'active', 'completed'], true))
                                        <span class="px-2.5 py-0.5 text-[11px] font-bold bg-amber-50 text-amber-700 border border-amber-200 rounded-full animate-pulse">
                                            Perlu Ditentukan
                                        </span>
                                    @endif
                                </div>
                                <div class="mt-2">
                                    @if ($academicAdvisor)
                                        <p class="text-base font-bold text-slate-800 line-clamp-2" title="{{ $academicAdvisor->name }}">
                                            {{ $academicAdvisor->name }}
                                        </p>
                                        <div class="text-xs text-slate-500 mt-1 space-y-0.5">
                                            <p class="[overflow-wrap:anywhere]"><span class="text-slate-400">Email:</span> <span class="font-mono text-slate-700">{{ $academicAdvisor->email }}</span></p>
                                            <p class="[overflow-wrap:anywhere]"><span class="text-slate-400">{{ $profile?->isSchoolStudent() ? 'Sekolah' : 'Kampus' }}:</span> <strong>{{ is_string($academicAdvisor->university) ? $academicAdvisor->university : ($academicAdvisor->universityRelation?->name ?? $academicAdvisor->university?->name ?? $univName ?? $profile->universitas) }}</strong></p>
                                        </div>
                                    @elseif ($dplEnabled && $application && in_array($rawAppSt, ['accepted', 'active', 'completed'], true))
                                        <p class="text-sm font-semibold text-slate-700">Belum memilih pembimbing</p>
                                        <p class="text-xs text-slate-400 mt-1">Pembimbing akademik dari perguruan tinggi Anda.</p>
                                    @else
                                        <p class="text-sm font-semibold text-slate-400">Belum Tersedia</p>
                                        <p class="text-xs text-slate-400 mt-1">Tersedia setelah diterima magang.</p>
                                    @endif
                                </div>
                            </div>
                            <div class="mt-4 pt-2 border-t border-slate-50 flex items-center justify-between">
                                @if ($dplEnabled && $application && in_array($rawAppSt, ['accepted', 'active', 'completed'], true))
                                    <button type="button"
                                        onclick="const el = document.getElementById('change-advisor-box'); el.classList.toggle('hidden'); if(!el.classList.contains('hidden')) el.scrollIntoView({behavior: 'smooth'});"
                                        class="text-xs font-bold text-blue-600 hover:text-blue-800 cursor-pointer">
                                        {{ $academicAdvisor ? 'Ganti Pembimbing' : 'Pilih Pembimbing' }}
                                    </button>
                                @else
                                    <span class="text-[11px] text-slate-400">-</span>
                                @endif
                            </div>
                        </div>

                        <!-- Card 3: Mentor Lapangan (Desktop) -->
                        <div class="bg-white p-6 rounded-3xl shadow-sm border border-slate-100 flex flex-col justify-between">
                            <div>
                                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Mentor Lapangan</p>
                                <div class="mt-2">
                                    <p class="text-base font-bold text-slate-800 line-clamp-2" title="{{ $mentor ? $mentor->name : 'Belum Diplot Dinas' }}">
                                        {{ $mentor ? $mentor->name : 'Belum Diplot Dinas' }}
                                    </p>
                                    <p class="text-xs text-slate-400 mt-1 leading-relaxed">
                                        Ditugaskan resmi oleh instansi penempatan magang Anda.
                                    </p>
                                </div>
                            </div>
                            <div class="mt-4 pt-2 border-t border-slate-50">
                                @if ($mentor || $placement)
                                    <div class="flex flex-wrap gap-2">
                                        @if ($mentor)
                                            <x-chat-button :user="$mentor" label="Chat Mentor" />
                                        @endif
                                        @if ($placement)
                                            <x-chat-group-button :placement="$placement" />
                                        @endif
                                    </div>
                                @else
                                    <span class="text-[11px] text-slate-400">-</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- FORM PILIH PEMBIMBING (DESKTOP - MUNCUL TEPAT DI BAWAH 3 KARTU, DETAIL PENEMPATAN TURUN KE BAWAH) -->
                    @if ($dplEnabled && $application && in_array($rawAppSt, ['accepted', 'active', 'completed'], true))
                        <div id="change-advisor-box" class="{{ $academicAdvisor ? 'hidden' : '' }} bg-white rounded-3xl p-6 border border-slate-200 shadow-sm space-y-4 scroll-mt-6">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                                <h4 class="font-bold text-slate-800 text-base">Pilih Pembimbing</h4>
                                @if ($academicAdvisor)
                                    <button type="button"
                                        onclick="document.getElementById('change-advisor-box').classList.add('hidden')"
                                        class="text-xs text-slate-400 hover:text-slate-600 font-bold transition cursor-pointer">
                                        ✕ Tutup
                                    </button>
                                @endif
                            </div>
                            <form action="{{ route('student.select_advisor') }}" method="POST" class="space-y-4">
                                @csrf
                                <div>
                                    <label for="academic_advisor_id"
                                        class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                        Pilih Pembimbing Terdaftar: {{ $univName ?? $profile->universitas ?? 'Kampus Peserta Magang' }}
                                    </label>
                                    <select id="academic_advisor_id" name="academic_advisor_id" required
                                        class="w-full text-xs sm:text-sm border-slate-200 rounded-xl focus:ring-blue-500 focus:border-blue-500 shadow-2xs p-2.5">
                                        <option value="">-- Pilih Pembimbing --</option>
                                        @if(isset($availableDosens))
                                            @foreach ($availableDosens as $dosen)
                                                <option value="{{ $dosen->id }}" {{ optional($placement)->academic_advisor_id == $dosen->id ? 'selected' : '' }}>
                                                    {{ $dosen->name }} —
                                                    {{ is_string($dosen->university) ? $dosen->university : ($dosen->universityRelation?->name ?? $dosen->university?->name ?? 'Pembimbing') }}
                                                    ({{ $dosen->email }})
                                                </option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>

                                <!-- Baris Aksi Terpadu -->
                                <div class="pt-1 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                    <div class="flex items-center gap-2">
                                        <button type="submit"
                                            class="w-full sm:w-auto px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-xl shadow-xs transition cursor-pointer">
                                            {{ __('Simpan Pembimbing') }}
                                        </button>
                                        @if ($academicAdvisor)
                                            <button type="button"
                                                onclick="document.getElementById('change-advisor-box').classList.add('hidden')"
                                                class="px-3 py-2.5 text-xs font-bold text-slate-600 hover:text-slate-800 transition rounded-xl hover:bg-slate-100 cursor-pointer">
                                                Batal
                                            </button>
                                        @endif
                                    </div>
                                    <button type="button" @click="openNewDosenModal = true"
                                        class="text-xs text-blue-600 hover:text-blue-800 font-semibold underline cursor-pointer text-left sm:text-right">
                                        Pembimbing tidak ditemukan? Input Pembimbing Baru
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endif

                    <!-- DETAIL BANNER PENGAJUAN AKTIF (DESKTOP) -->
                    @if ($application)
                        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm space-y-4">
                            <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                                <h4 class="font-bold text-slate-800 text-base">Detail Penempatan Magang</h4>
                                @if (in_array($rawAppSt, ['accepted', 'active', 'completed'], true))
                                    <a href="{{ route('student.application.letter', $application->id) }}" target="_blank"
                                        class="text-xs font-bold text-blue-600 hover:text-blue-800 inline-flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                        <span>Unduh Surat Balasan Dinas</span>
                                    </a>
                                @endif
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                                <p><span class="text-slate-500">Instansi Penempatan:</span>
                                    <strong>{{ $application->unit->agencyProfile->agency_name ?? '-' }}</strong>
                                </p>
                                <p><span class="text-slate-500">Unit Kerja:</span>
                                    <strong>{{ $application->unit->name ?? '-' }}</strong>
                                </p>
                                <p><span class="text-slate-500">Periode Magang:</span>
                                    <strong>{{ \Carbon\Carbon::parse($application->start_date)->translatedFormat('d M Y') }} s/d
                                        {{ \Carbon\Carbon::parse($application->end_date)->translatedFormat('d M Y') }}</strong>
                                </p>
                            </div>

                            @if($application->group_id && $application->group)
                                <div class="mt-4 pt-3 border-t border-slate-100 p-4 rounded-2xl bg-indigo-50/70 border border-indigo-200/80 space-y-2">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                        <div class="flex items-center gap-2">
                                            <span class="px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-wider bg-indigo-600 text-white">
                                                Kelompok Magang
                                            </span>
                                            <span class="font-extrabold text-sm text-slate-900">{{ $application->group->name }}</span>
                                            <span class="text-xs text-indigo-700 font-bold font-mono">({{ $application->group->code }})</span>
                                        </div>
                                        <span class="text-xs font-semibold text-slate-600">
                                            Peran Anda: <strong class="text-indigo-800">{{ $application->role_in_group === 'leader' ? 'Ketua Kelompok' : 'Anggota Tim' }}</strong>
                                        </span>
                                    </div>
                                    <div class="pt-2 border-t border-indigo-100 text-xs">
                                        <span class="font-bold text-slate-700 block mb-1">Rekan Satu Tim ({{ $application->group->applications->count() }} Orang):</span>
                                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-2">
                                            @foreach($application->group->applications as $grpMember)
                                                <div class="p-2 rounded-xl bg-white border border-indigo-100 flex items-center justify-between">
                                                    <div class="min-w-0">
                                                        <div class="text-xs font-bold text-slate-900 [overflow-wrap:anywhere] {{ $grpMember->id === $application->id ? 'text-indigo-700' : '' }}">
                                                            {{ $grpMember->user?->name }} {{ $grpMember->id === $application->id ? '(Anda)' : '' }}
                                                        </div>
                                                        <div class="text-[10px] text-slate-400 font-mono">{{ $grpMember->user?->studentProfile?->nim ?? '-' }}</div>
                                                    </div>
                                                    <div class="flex items-center gap-1 shrink-0">
                                                        <span class="text-[9px] font-black px-1.5 py-0.5 rounded {{ $grpMember->role_in_group === 'leader' ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-600' }}">
                                                            {{ $grpMember->role_in_group === 'leader' ? 'Ketua' : 'Anggota' }}
                                                        </span>
                                                        <span class="text-[9px] font-bold px-1.5 py-0.5 rounded {{ $grpMember->statusValue() === 'active' ? 'bg-blue-50 text-blue-700 border border-blue-200' : ($grpMember->statusValue() === 'accepted' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($grpMember->statusValue() === 'completed' ? 'bg-indigo-50 text-indigo-700 border border-indigo-200' : 'bg-slate-100 text-slate-600')) }}">
                                                            {{ ucfirst($grpMember->statusValue()) }}
                                                        </span>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                            <div>
                                <h4 class="font-bold text-slate-800 text-base">Detail Penempatan Magang</h4>
                                <p class="text-xs text-slate-500 mt-1">Anda belum memiliki pengajuan magang yang aktif.</p>
                            </div>
                            <a href="{{ route('student.application.create') }}"
                                class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-bold rounded-xl text-xs transition shadow-sm">
                                <span>Buat Pengajuan Baru</span>
                            </a>
                        </div>
                    @endif

                </div>

                @include('student.partials.mobile_status_cards')

        </div>
    </div>
</x-app-layout>
