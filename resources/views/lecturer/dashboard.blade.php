<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-bold text-xl sm:text-2xl text-slate-900 leading-tight">
                    Portal Pembimbing
                </h2>
            </div>
            
            <div class="flex items-center">
                <span class="inline-flex items-center px-3 py-1 bg-slate-100 text-slate-700 rounded-full text-xs font-medium">
                   {{ is_string($lecturer->university) ? $lecturer->university : ($lecturer->universityRelation?->name ?? $lecturer->university?->name ?? 'Kampus/Sekolah Mitra') }}
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5 sm:space-y-6">

            <!-- Flash Alert Messages -->
            @if (session('success'))
                <div class="p-4 bg-emerald-50 rounded-2xl text-emerald-900 text-sm font-medium flex items-center justify-between">
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (auth()->user()->isPendingApproval())
                <!-- Akun Pembimbing daftar mandiri belum disetujui -->
                <div class="p-4 sm:p-5 bg-amber-50 border border-amber-200 rounded-2xl text-amber-950" role="status">
                    <p class="text-base font-bold">Akun Anda menunggu persetujuan</p>
                    <p class="text-sm mt-1 leading-relaxed">
                        Admin Kampus/Sekolah {{ auth()->user()->university ? '('.auth()->user()->university.')' : '' }} perlu menyetujui akun Anda terlebih dahulu.
                        Setelah disetujui, peserta magang dapat memilih Anda sebagai pembimbing dan daftar bimbingan akan muncul di halaman ini.
                        Bila lama belum disetujui, hubungi Admin Kampus/Sekolah Anda atau Dispusip Surabaya.
                    </p>
                </div>
            @endif

            {{-- PUSAT TINDAKAN DPL (Clean dan Simple Alert Center) --}}
            @php
                $hasUrgent = ($actionAlerts['pending_reports']->count() > 0) || 
                             ($actionAlerts['urgent_ending']->count() > 0) || 
                             ($actionAlerts['pending_logbooks_count'] > 0);
            @endphp
            @if ($hasUrgent)
                <div class="bg-white rounded-2xl p-5 shadow-xs space-y-4">
                    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2 pb-2">
                        <div class="flex items-center gap-2">
                            <h3 class="text-lg sm:text-sm font-bold text-slate-900">Perlu Tindakan Pembimbing <span class="sr-only">Smart Action Center</span></h3>
                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-100 text-amber-800">Prioritas</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                        <!-- Alert 1: Laporan Akhir Pending -->
                        <div class="p-4 rounded-xl bg-slate-50 {{ $actionAlerts['pending_reports']->count() > 0 ? 'flex' : 'hidden sm:flex' }} flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-2 text-base sm:text-xs font-bold sm:font-semibold text-slate-800 sm:text-slate-700">
                                    <span>Naskah Laporan Akhir</span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $actionAlerts['pending_reports']->count() > 0 ? 'bg-amber-100 text-amber-800' : 'bg-slate-200 text-slate-600' }}">
                                        {{ $actionAlerts['pending_reports']->count() }} Menunggu
                                    </span>
                                </div>
                                <p class="text-base sm:text-xs text-slate-700 sm:text-slate-600 mt-2 leading-relaxed">
                                    @if ($actionAlerts['pending_reports']->count() === 1)
                                        Naskah laporan akhir dari {{ $actionAlerts['pending_reports']->first()->application->user->name ?? 'Peserta Magang' }} menunggu persetujuan Anda.
                                    @elseif ($actionAlerts['pending_reports']->count() > 1)
                                        {{ $actionAlerts['pending_reports']->count() }} naskah laporan akhir peserta magang menunggu persetujuan Anda.
                                    @else
                                        Semua naskah laporan sudah selesai diperiksa.
                                    @endif
                                </p>
                            </div>
                            @if ($actionAlerts['pending_reports']->count() > 0)
                                <a href="{{ route('lecturer.students.show', $actionAlerts['pending_reports']->first()->id) }}" class="mt-4 min-h-[52px] sm:min-h-0 inline-flex items-center justify-center py-2 px-3 bg-blue-600 hover:bg-blue-700 text-white text-base sm:text-xs font-bold rounded-xl sm:rounded-lg transition text-center shadow-xs">
                                    {{ $actionAlerts['pending_reports']->count() === 1 ? 'Review Laporan' : 'Review ' . $actionAlerts['pending_reports']->count() . ' Laporan' }}
                                </a>
                            @else
                                <div class="mt-auto pt-4 flex items-center gap-1.5 text-xs text-slate-400 font-medium">
                                    <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    <span>Semua naskah tuntas</span>
                                </div>
                            @endif
                        </div>

                        {{-- Alert 2: Mahasiswa Mendekati Akhir Magang dan Belum Dinilai --}}
                        <div class="p-4 rounded-xl bg-slate-50 {{ $actionAlerts['urgent_ending']->count() > 0 ? 'flex' : 'hidden sm:flex' }} flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-2 text-base sm:text-xs font-bold sm:font-semibold text-slate-800 sm:text-slate-700">
                                    <span>Evaluasi Akhir</span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $actionAlerts['urgent_ending']->count() > 0 ? 'bg-amber-100 text-amber-800' : 'bg-slate-200 text-slate-600' }}">
                                        {{ $actionAlerts['urgent_ending']->count() }} Belum Lengkap
                                    </span>
                                </div>
                                <p class="text-base sm:text-xs text-slate-700 sm:text-slate-600 mt-2 leading-relaxed">
                                    @if ($actionAlerts['urgent_ending']->count() === 1)
                                        Peserta Magang mendekati akhir magang ({{ $actionAlerts['urgent_ending']->first()->application->user->name ?? 'Peserta Magang' }}), lembar evaluasi belum lengkap untuk penerbitan sertifikat.
                                    @elseif ($actionAlerts['urgent_ending']->count() > 1)
                                        {{ $actionAlerts['urgent_ending']->count() }} peserta magang mendekati akhir magang, lembar evaluasi belum lengkap untuk penerbitan sertifikat.
                                    @else
                                        Semua peserta magang aktif yang mendekati akhir magang telah dievaluasi.
                                    @endif
                                </p>
                            </div>
                            @if ($actionAlerts['urgent_ending']->count() > 0)
                                <a href="{{ $actionAlerts['urgent_ending']->count() === 1 ? route('lecturer.students.show', $actionAlerts['urgent_ending']->first()->id) : route('lecturer.monitoring.index', ['tab' => 'active']) }}" class="mt-4 min-h-[52px] sm:min-h-0 inline-flex items-center justify-center py-2 px-3 bg-blue-600 hover:bg-blue-700 text-white text-base sm:text-xs font-bold rounded-xl sm:rounded-lg transition text-center shadow-xs">
                                    {{ $actionAlerts['urgent_ending']->count() === 1 ? 'Tinjau Progres' : 'Tinjau ' . $actionAlerts['urgent_ending']->count() . ' Peserta Magang' }}
                                </a>
                            @else
                                <div class="mt-auto pt-4 flex items-center gap-1.5 text-xs text-slate-400 font-medium">
                                    <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    <span>Semua evaluasi tuntas</span>
                                </div>
                            @endif
                        </div>

                        {{-- Alert 3: Logbook Perlu Review DPL --}}
                        <div class="p-4 rounded-xl bg-slate-50 {{ $actionAlerts['pending_logbooks_count'] > 0 ? 'flex' : 'hidden sm:flex' }} flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-2 text-base sm:text-xs font-bold sm:font-semibold text-slate-800 sm:text-slate-700">
                                    <span>Logbook Harian</span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $actionAlerts['pending_logbooks_count'] > 0 ? 'bg-blue-100 text-blue-800' : 'bg-slate-200 text-slate-600' }}">
                                        {{ $actionAlerts['pending_logbooks_count'] }} Menunggu
                                    </span>
                                </div>
                                <p class="text-base sm:text-xs text-slate-700 sm:text-slate-600 mt-2 leading-relaxed">
                                    @if ($actionAlerts['pending_logbooks_count'] > 0)
                                        Catatan aktivitas harian peserta magang menunggu verifikasi Anda.
                                    @else
                                        Seluruh logbook peserta magang telah selesai ditinjau.
                                    @endif
                                </p>
                            </div>
                            @if ($actionAlerts['pending_logbooks_count'] > 0)
                                <a href="{{ route('lecturer.logbooks.index') }}" class="mt-4 min-h-[52px] sm:min-h-0 inline-flex items-center justify-center py-2 px-3 bg-blue-600 hover:bg-blue-700 text-white text-base sm:text-xs font-bold rounded-xl sm:rounded-lg transition text-center shadow-xs">
                                    Tinjau Logbook
                                </a>
                            @else
                                <div class="mt-auto pt-4 flex items-center gap-1.5 text-xs text-slate-400 font-medium">
                                    <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    <span>Seluruh logbook tuntas</span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
                        
            <!-- 1. STATS METRICS (Clean Minimalist Cards - No Heavy Borders) -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                
                {{-- Total Mahasiswa Bimbingan --}}
                <div class="bg-white p-4 sm:p-5 rounded-2xl shadow-xs flex flex-col justify-between">
                    <div>
                        <span class="text-sm sm:text-xs font-semibold sm:font-medium text-slate-700 sm:text-slate-500 sm:uppercase sm:tracking-wider block">Total Bimbingan</span>
                        <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">{{ $stats['total_students'] }}</div>
                    </div>
                    <span class="hidden sm:block text-xs text-slate-400 mt-2">Peserta Magang aktif</span>
                </div>

                <!-- Evaluasi Selesai -->
                <div class="bg-white p-4 sm:p-5 rounded-2xl shadow-xs flex flex-col justify-between">
                    <div>
                        <span class="text-sm sm:text-xs font-semibold sm:font-medium text-slate-700 sm:text-slate-500 sm:uppercase sm:tracking-wider block">Sudah Dinilai</span>
                        <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">{{ $stats['total_evaluated'] }}</div>
                    </div>
                    <span class="hidden sm:block text-xs text-slate-400 mt-2">Evaluasi tersimpan</span>
                </div>

                <!-- Laporan Akhir Masuk / Pending -->
                <div class="bg-white p-4 sm:p-5 rounded-2xl shadow-xs flex flex-col justify-between">
                    <div>
                        <span class="text-sm sm:text-xs font-semibold sm:font-medium text-slate-700 sm:text-slate-500 sm:uppercase sm:tracking-wider block">Laporan ACC</span>
                        <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">{{ $stats['total_reports_approved'] }}</div>
                    </div>
                    <span class="hidden sm:block text-xs text-slate-600 mt-2">Disetujui Mentor atau Pembimbing</span>
                </div>

                <!-- Belum Dinilai -->
                <div class="bg-white p-4 sm:p-5 rounded-2xl shadow-xs flex flex-col justify-between">
                    <div>
                        <span class="text-sm sm:text-xs font-semibold sm:font-medium text-slate-700 sm:text-slate-500 sm:uppercase sm:tracking-wider block">Belum Dinilai</span>
                        <div class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">{{ $stats['total_pending_eval'] }}</div>
                    </div>
                    <span class="hidden sm:block text-xs text-slate-400 mt-2">Menunggu evaluasi</span>
                </div>

            </div>

            <!-- 2. FILTER dan SEARCH (Clean Minimalist Form) -->
            @php $hasDashFilter = request()->hasAny(['search', 'unit_id', 'agency_id', 'report_status']); @endphp
            <div class="bg-white rounded-2xl p-4 sm:p-5 shadow-xs" x-data="{ cari: @js($hasDashFilter) }">
                <button type="button" @click="cari = !cari" :aria-expanded="cari.toString()"
                        class="sm:hidden w-full min-h-[48px] inline-flex items-center justify-between gap-2 text-base font-bold text-slate-900">
                    <span>Cari atau saring peserta</span>
                    <svg class="w-5 h-5 transition" :class="cari && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <form method="GET" action="{{ route('lecturer.dashboard') }}" :class="{ 'hidden': !cari }" class="{{ $hasDashFilter ? '' : 'hidden' }} sm:!flex mt-3 sm:mt-0 flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 sm:gap-3">
                    <div class="relative flex-1 w-full">
                        <div class="absolute inset-y-0 left-0 flex items-center pointer-events-none text-slate-400 pl-3.5">
                            <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama peserta magang, NIM/NIS, atau program studi..." 
                               class="w-full min-h-[44px] sm:min-h-0 text-xs sm:text-sm bg-white border border-slate-200 focus:border-blue-600 focus:ring-1 focus:ring-blue-600 rounded-xl pl-10 pr-3.5 py-2.5 transition shadow-2xs">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 sm:flex sm:items-center gap-2 w-full sm:w-auto">
                        <select name="report_status" class="min-h-[44px] sm:min-h-0 py-2.5 px-3.5 text-xs sm:text-sm bg-white border border-slate-200 focus:border-blue-600 focus:ring-1 focus:ring-blue-600 rounded-xl font-medium w-full sm:w-48 sm:max-w-xs truncate transition shadow-2xs">
                            <option value="">Semua Status Laporan</option>
                            <option value="pending" {{ request('report_status') == 'pending' ? 'selected' : '' }}>Menunggu Review (Pending)</option>
                            <option value="revision" {{ request('report_status') == 'revision' ? 'selected' : '' }}>Perlu Revisi</option>
                            <option value="approved" {{ request('report_status') == 'approved' ? 'selected' : '' }}>Disetujui (Approved)</option>
                            <option value="none" {{ request('report_status') == 'none' ? 'selected' : '' }}>Belum Unggah Laporan</option>
                        </select>

                        <select name="unit_id" class="min-h-[44px] sm:min-h-0 py-2.5 px-3.5 text-xs sm:text-sm bg-white border border-slate-200 focus:border-blue-600 focus:ring-1 focus:ring-blue-600 rounded-xl font-medium w-full sm:w-48 sm:max-w-xs truncate transition shadow-2xs">
                            <option value="">Semua Unit Bidang</option>
                            @foreach($units ?? [] as $u)
                                <option value="{{ $u->id }}" {{ request('unit_id') == $u->id ? 'selected' : '' }}>
                                    {{ $u->name }}
                                </option>
                            @endforeach
                        </select>

                        <div class="flex items-center gap-2 col-span-1 sm:col-span-2 sm:flex-initial shrink-0">
                            <button type="submit" class="flex-1 sm:flex-initial min-h-[44px] sm:min-h-0 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm font-bold rounded-xl shadow-xs transition cursor-pointer shrink-0">
                                Filter
                            </button>

                            @if(request()->hasAny(['search', 'unit_id', 'agency_id', 'report_status']))
                                <a href="{{ route('lecturer.dashboard') }}" class="inline-flex items-center justify-center min-h-[44px] sm:min-h-0 px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs sm:text-sm font-semibold rounded-xl transition text-center shrink-0">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>

            {{-- 3. DAFTAR MAHASISWA BIMBINGAN DPL (Clean Surface, No Heavy Outer Border) --}}
            <div class="bg-white rounded-2xl shadow-xs overflow-hidden">
                <div class="p-4 sm:p-5 flex items-center justify-between border-b border-slate-100">
                    <div>
                        <h3 class="font-bold text-sm sm:text-base text-slate-900">Peserta Bimbingan Magang</h3>
                    </div>
                    <span class="text-xs text-slate-600 font-semibold bg-slate-100 px-3 py-1 rounded-full">{{ $placements->count() }} Peserta Magang</span>
                </div>

                <!-- 1. TAMPILAN MOBILE dan TABLET (< 1024px) -->
                <div class="block lg:hidden divide-y divide-slate-100">
                    @forelse($placements as $p)
                        @php
                            $student = $p->application?->user;
                            $profile = $student?->studentProfile;
                            $unit = $p->application?->unit;
                            $agency = $unit?->agencyProfile;
                            $mentor = $p->mentor ?? $p->pembimbing;
                            $eval = $p->evaluation;
                            $finalReport = $p->finalreport;
                            $logbooksCount = $p->logbooks->count();

                            $univ = $eval?->getUniversity() ?? ($student ? app(\App\Services\UniversityResolver::class)->forUser($student) : null);
                            $evalPolicy = \App\Support\EvaluationPolicy::for($univ, $p);
                            $scheme = $evalPolicy->scheme;
                            $weightLecturer = $evalPolicy->weightLecturer;
                            $isMentorOnly = ($scheme === 'mentor_only' || $weightLecturer === 0);

                            $nilaiDinas = $eval ? ($eval->nilai_pembimbing ?? 0) : 0;
                            $hasEval = $eval && (($eval->nilai_akademik ?? 0) > 0 || ($eval->nilai_dosen ?? 0) > 0);
                        @endphp
                        <div class="p-4 space-y-3 hover:bg-slate-50/60 transition">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-2.5 min-w-0 flex-1">
                                    <div class="w-9 h-9 rounded-full bg-slate-100 text-slate-700 font-bold flex items-center justify-center text-xs shrink-0">
                                        {{ strtoupper(substr($student->name ?? 'M', 0, 2)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-bold text-base sm:text-sm text-slate-900 leading-snug break-words sm:[overflow-wrap:anywhere]" title="{{ $student->name ?? '-' }}">{{ $student->name ?? '-' }}</p>
                                        @if($p->application?->group_id && $p->application?->group)
                                            <div class="mt-0.5">
                                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                                    Kelompok: {{ $p->application->group->name }} ({{ $p->application->role_in_group === 'leader' ? 'Ketua' : 'Anggota' }})
                                                </span>
                                            </div>
                                        @endif
                                        <p class="text-sm sm:text-xs text-slate-600 sm:text-slate-500 mt-0.5">{{ $profile?->nim ?? '-' }}<span class="hidden sm:inline"> &bull; {{ $profile?->jurusan ?? '-' }}</span></p>
                                    </div>
                                </div>
                                <div class="shrink-0">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-700">
                                        {{ $logbooksCount }} Logbook
                                    </span>
                                </div>
                            </div>

                            <div class="bg-slate-50 p-3.5 rounded-xl text-sm sm:text-xs space-y-2">
                                <div class="hidden sm:block text-slate-600">
                                    <span class="text-slate-500 font-medium">Instansi:</span> 
                                    <span class="font-semibold text-slate-800">{{ $agency->agency_name ?? '-' }} ({{ $unit->name ?? '-' }})</span>
                                </div>
                                <div class="hidden sm:block text-slate-600">
                                    <span class="text-slate-500 font-medium">Mentor:</span> 
                                    <span class="font-semibold text-slate-800">{{ $mentor->name ?? 'Belum Ditugaskan' }}</span>
                                </div>
                                <div class="flex flex-wrap items-center justify-between gap-2 sm:pt-2 sm:border-t border-slate-200/60 text-sm sm:text-xs">
                                    <span class="text-slate-500">Laporan: 
                                        @if(!$finalReport)
                                            <span class="text-slate-400 italic">Belum Unggah</span>
                                        @else
                                            <x-status-badge type="review" :status="$finalReport->status" />
                                        @endif
                                    </span>
                                    <span>
                                        @if($isMentorOnly)
                                            @if($nilaiDinas > 0)
                                                <span class="text-emerald-800 font-bold bg-emerald-50 px-2.5 py-0.5 rounded-md">Dinas: {{ number_format($nilaiDinas, 1) }}</span>
                                            @else
                                                <span class="text-amber-700 font-semibold bg-amber-50 px-2.5 py-0.5 rounded-md">Menunggu Dinas</span>
                                            @endif
                                        @else
                                            @if($hasEval)
                                                <span class="text-blue-700 font-bold bg-blue-50 px-2.5 py-0.5 rounded-md">Nilai Pembimbing: {{ number_format($eval->nilai_dosen_calculated, 1) }}</span>
                                            @else
                                                <span class="text-amber-700 font-semibold bg-amber-50 px-2.5 py-0.5 rounded-md">Belum Dinilai</span>
                                            @endif
                                        @endif
                                    </span>
                                </div>
                            </div>

                            <div>
                                <a href="{{ route('lecturer.students.show', $p->id) }}" 
                                   class="inline-flex items-center justify-center w-full py-2.5 px-4 bg-blue-600 hover:bg-blue-700 text-white text-base sm:text-xs font-bold rounded-xl transition shadow-xs text-center min-h-[52px] sm:min-h-[38px]">
                                    {{ $isMentorOnly ? 'Detail Peserta Magang' : 'Detail dan Nilai' }}
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="p-6 text-center text-slate-400 text-xs">
                            Belum ada peserta bimbingan magang yang ditugaskan kepada Anda.
                        </div>
                    @endforelse
                </div>

                <!-- 2. TAMPILAN DESKTOP (Tabel Presisi Tanpa Scrollbar Horizontal) -->
                <div class="hidden lg:block w-full">
                    <table class="w-full table-fixed divide-y divide-slate-100 text-left text-xs">
                        <thead class="bg-slate-50/75 text-slate-500 font-bold uppercase tracking-wider text-[11px]">
                            <tr>
                                <th class="py-3.5 px-4 w-[23%]">Peserta Magang</th>
                                <th class="py-3.5 px-4 w-[21%]">Instansi dan Unit Kerja</th>
                                <th class="py-3.5 px-4 w-[18%]">Mentor Dinas</th>
                                <th class="py-3.5 px-3 w-[9%] text-center">Logbook</th>
                                <th class="py-3.5 px-3 w-[10%] text-center">Laporan Akhir</th>
                                <th class="py-3.5 px-3 w-[10%] text-center">Evaluasi Nilai</th>
                                <th class="py-3.5 px-4 w-[9%] text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($placements as $p)
                                @php
                                    $student = $p->application?->user;
                                    $profile = $student?->studentProfile;
                                    $unit = $p->application?->unit;
                                    $agency = $unit?->agencyProfile;
                                    $mentor = $p->mentor ?? $p->pembimbing;
                                    $eval = $p->evaluation;
                                    $hasEval = $eval && (($eval->nilai_akademik ?? 0) > 0 || ($eval->nilai_dosen ?? 0) > 0);
                                    $finalReport = $p->finalreport;
                                    $logbooksCount = $p->logbooks->count();

                                    $univ = $eval?->getUniversity() ?? ($student ? app(\App\Services\UniversityResolver::class)->forUser($student) : null);
                                    $evalPolicy = \App\Support\EvaluationPolicy::for($univ, $p);
                                    $scheme = $evalPolicy->scheme;
                                    $weightLecturer = $evalPolicy->weightLecturer;
                                    $isMentorOnly = ($scheme === 'mentor_only' || $weightLecturer === 0);
                                    $nilaiDinas = $eval ? ($eval->nilai_pembimbing ?? 0) : 0;
                                @endphp
                                <tr class="hover:bg-slate-50/80 transition">
                                    
                                    <!-- Student Info -->
                                    <td class="py-4 px-4">
                                        <div class="font-bold text-slate-900 text-xs sm:text-sm [overflow-wrap:anywhere]" title="{{ $student->name ?? '-' }}">{{ $student->name ?? '-' }}</div>
                                        @if($p->application?->group_id && $p->application?->group)
                                            <div class="mt-0.5 [overflow-wrap:anywhere]">
                                                <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                                    Kelompok: {{ $p->application->group->name }} ({{ $p->application->role_in_group === 'leader' ? 'Ketua' : 'Anggota' }})
                                                </span>
                                            </div>
                                        @endif
                                        <div class="text-[11px] text-slate-500 font-medium [overflow-wrap:anywhere]">NIM/NIS: {{ $profile?->nim ?? '-' }}</div>
                                        <div class="text-[11px] text-slate-600 [overflow-wrap:anywhere]">{{ $profile?->jurusan ?? '-' }}</div>
                                    </td>

                                    <!-- Placement Location -->
                                    <td class="py-4 px-4">
                                        <div class="font-semibold text-slate-800 text-xs [overflow-wrap:anywhere]" title="{{ $agency->agency_name ?? '-' }}">{{ $agency->agency_name ?? '-' }}</div>
                                        <div class="text-[11px] text-slate-500 mt-0.5 [overflow-wrap:anywhere]" title="{{ $unit->name ?? '-' }}">{{ $unit->name ?? '-' }}</div>
                                    </td>

                                    <!-- Mentor Info -->
                                    <td class="py-4 px-4">
                                        <div class="font-medium text-slate-800 text-xs [overflow-wrap:anywhere]" title="{{ $mentor->name ?? 'Belum Ditugaskan' }}">{{ $mentor->name ?? 'Belum Ditugaskan' }}</div>
                                        <div class="text-[11px] text-slate-500 mt-0.5">
                                            @if($nilaiDinas > 0)
                                                <span class="text-emerald-700 font-semibold">Dinas: {{ number_format($nilaiDinas, 1) }}</span>
                                            @else
                                                <span class="text-slate-400">Belum dinilai</span>
                                            @endif
                                        </div>
                                    </td>

                                    <!-- Logbook Counter -->
                                    <td class="py-4 px-3 text-center">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-700">
                                            {{ $logbooksCount }} Entri
                                        </span>
                                    </td>

                                    <!-- Final Report Status -->
                                    <td class="py-4 px-3 text-center">
                                        @if(!$finalReport)
                                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-500">
                                                Belum Unggah
                                            </span>
                                        @else
                                            <x-status-badge type="review" :status="$finalReport->status" />
                                        @endif
                                    </td>

                                    {{-- Dual-Status Nilai (Dinas dan DPL) dan Kumulatif --}}
                                    <td class="py-3 px-3 text-center">
                                        <div class="flex flex-col items-center gap-1">
                                            @if($isMentorOnly)
                                                @if($nilaiDinas > 0)
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-md text-[11px] font-bold bg-emerald-50 text-emerald-800">
                                                        Dinas: {{ number_format($nilaiDinas, 1) }}
                                                    </span>
                                                @else
                                                    <span class="px-2.5 py-0.5 rounded-md text-[11px] font-medium bg-amber-50 text-amber-700">
                                                        Dinas: Menunggu
                                                    </span>
                                                @endif
                                                <span class="text-[10px] text-slate-400">100% Nilai Dinas</span>
                                            @else
                                                {{-- Dual Indicator: Mentor + DPL --}}
                                                <div class="flex items-center gap-1.5">
                                                    @if($nilaiDinas > 0)
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-slate-100 text-slate-700" title="Nilai Pembimbing Lapangan Dinas">
                                                            Dinas: {{ number_format($nilaiDinas, 1) }}
                                                        </span>
                                                    @else
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-medium bg-slate-100 text-slate-400" title="Mentor Dinas belum menilai">
                                                            Dinas: -
                                                        </span>
                                                    @endif

                                                    @if($hasEval)
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-blue-50 text-blue-700" title="Nilai Akademik Pembimbing">
                                                            Pembimbing: {{ number_format($eval->nilai_dosen_calculated, 1) }}
                                                        </span>
                                                    @else
                                                        <a href="{{ route('lecturer.evaluations.create', $p->id) }}" class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-bold bg-rose-50 text-rose-700 hover:bg-rose-100 transition" title="Pembimbing belum mengisi nilai">
                                                            Nilai
                                                        </a>
                                                    @endif
                                                </div>

                                                <!-- Kumulatif Final -->
                                                @if($eval && $eval->nilai_akhir > 0)
                                                    <span class="text-[11px] font-bold text-slate-900 mt-0.5 block">
                                                        Akhir: <span class="text-blue-700">{{ number_format($eval->nilai_akhir, 1) }}</span> <span class="text-emerald-700 font-bold">({{ $eval->grade_calculated }})</span>
                                                    </span>
                                                @else
                                                    <span class="text-[10px] text-slate-400 italic">Belum Lengkap</span>
                                                @endif
                                            @endif
                                        </div>
                                    </td>

                                    <!-- Action Button (Detail only, zero BAP) -->
                                    <td class="py-4 px-4 text-right whitespace-nowrap">
                                        <a href="{{ route('lecturer.students.show', $p->id) }}" class="px-3.5 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 rounded-lg text-xs font-bold transition inline-block">
                                            Detail
                                        </a>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-12 text-center text-slate-400">
                                        Belum ada peserta bimbingan magang yang ditugaskan kepada Anda.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
