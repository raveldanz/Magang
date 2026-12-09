<x-app-layout>
    <x-control-center-style />
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-bold text-xl sm:text-2xl text-slate-900 leading-tight">
                Monitoring Peserta Bimbingan
            </h2>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

            <!-- Tab Switcher Navigation (Clean, Responsive, No Scrollbar) -->
            <div class="border-b border-slate-200">
                <nav class="flex items-center w-full sm:space-x-6 sm:w-auto" aria-label="Tabs">
                    <a href="{{ route('lecturer.monitoring.index', array_merge(request()->query(), ['tab' => 'active'])) }}" 
                        class="flex-1 sm:flex-initial min-h-[44px] py-3 px-1 border-b-2 text-xs sm:text-sm text-center flex items-center justify-center gap-1 sm:gap-2 transition cursor-pointer {{ ($tab ?? 'active') === 'active' ? 'border-blue-600 text-blue-600 font-bold' : 'border-transparent text-slate-600 hover:text-slate-800 hover:border-slate-300 font-semibold' }}">
                        <span class="sm:hidden">Aktif</span> {{-- status-guard:ignore --}}
                        <span class="hidden sm:inline">Peserta Aktif</span> {{-- status-guard:ignore --}}
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ ($tab ?? 'active') === 'active' ? 'bg-blue-100 text-blue-700' : 'bg-slate-100 text-slate-600' }}">{{ $stats['active'] }}</span>
                    </a>
                    <a href="{{ route('lecturer.monitoring.index', array_merge(request()->query(), ['tab' => 'completed'])) }}" 
                        class="flex-1 sm:flex-initial min-h-[44px] py-3 px-1 border-b-2 text-xs sm:text-sm text-center flex items-center justify-center gap-1 sm:gap-2 transition cursor-pointer {{ ($tab ?? '') === 'completed' ? 'border-blue-600 text-blue-600 font-bold' : 'border-transparent text-slate-600 hover:text-slate-800 hover:border-slate-300 font-semibold' }}">
                        <span class="sm:hidden">Selesai</span>
                        <span class="hidden sm:inline">Arsip Selesai</span>
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ ($tab ?? '') === 'completed' ? 'bg-blue-100 text-blue-700' : 'bg-slate-100 text-slate-600' }}">{{ $stats['completed'] }}</span>
                    </a>
                    <a href="{{ route('lecturer.monitoring.index', array_merge(request()->query(), ['tab' => 'upcoming'])) }}" 
                        class="flex-1 sm:flex-initial min-h-[44px] py-3 px-1 border-b-2 text-xs sm:text-sm text-center flex items-center justify-center gap-1 sm:gap-2 transition cursor-pointer {{ ($tab ?? '') === 'upcoming' ? 'border-blue-600 text-blue-600 font-bold' : 'border-transparent text-slate-600 hover:text-slate-800 hover:border-slate-300 font-semibold' }}">
                        <span class="sm:hidden">Calon</span>
                        <span class="hidden sm:inline">Calon Peserta</span>
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ ($tab ?? '') === 'upcoming' ? 'bg-blue-100 text-blue-700' : 'bg-slate-100 text-slate-600' }}">{{ $stats['upcoming'] }}</span>
                    </a>
                    <a href="{{ route('lecturer.monitoring.index', array_merge(request()->query(), ['tab' => 'all'])) }}" 
                        class="flex-1 sm:flex-initial min-h-[44px] py-3 px-1 border-b-2 text-xs sm:text-sm text-center flex items-center justify-center gap-1 sm:gap-2 transition cursor-pointer {{ ($tab ?? '') === 'all' ? 'border-blue-600 text-blue-600 font-bold' : 'border-transparent text-slate-600 hover:text-slate-800 hover:border-slate-300 font-semibold' }}">
                        <span>Semua</span>
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ ($tab ?? '') === 'all' ? 'bg-blue-100 text-blue-700' : 'bg-slate-100 text-slate-600' }}">{{ $stats['total'] }}</span>
                    </a>
                </nav>
            </div>

            <!-- Filter dan Search Bar (Clean Minimalist Form) -->
            @php $filterAktif = request()->filled('search') || request()->filled('unit_id'); @endphp
            <div class="bg-white rounded-2xl p-4 sm:p-5 shadow-xs border border-slate-200/80" x-data="{ buka: {{ $filterAktif ? 'true' : 'false' }} }">
                <button type="button" @click="buka = !buka" :aria-expanded="buka.toString()" class="sm:hidden w-full min-h-[48px] inline-flex items-center justify-between gap-2 text-base font-bold text-slate-900"><span>Cari atau saring peserta</span><svg class="w-5 h-5 transition" :class="buka && 'rotate-180'" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg></button>
                <form method="GET" action="{{ route('lecturer.monitoring.index') }}" :class="{ 'hidden': !buka }" class="{{ $filterAktif ? '' : 'hidden' }} sm:!flex mt-3 sm:mt-0 flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 sm:gap-3">
                    <input type="hidden" name="tab" value="{{ $tab ?? 'active' }}">

                    <div class="relative flex-1 min-w-0">
                        <div class="absolute inset-y-0 left-0 flex items-center pointer-events-none pl-3.5 text-slate-600">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama peserta magang atau NIM/NIS..."
                               class="w-full min-h-[44px] text-xs sm:text-sm bg-white border border-slate-300 focus:border-blue-600 focus:ring-1 focus:ring-blue-600 rounded-xl pl-10 pr-3.5 py-2.5 transition shadow-2xs">
                    </div>

                    <div class="w-full sm:w-64 sm:max-w-xs shrink-0">
                        <select name="unit_id" onchange="this.form.submit()"
                                class="w-full min-h-[44px] text-xs sm:text-sm bg-white border border-slate-300 focus:border-blue-600 focus:ring-1 focus:ring-blue-600 rounded-xl py-2.5 pl-3.5 pr-9 font-medium transition shadow-2xs truncate">
                            <option value="">Semua Unit Bidang</option>
                            @foreach ($units ?? [] as $u)
                                <option value="{{ $u->id }}" {{ request('unit_id') == $u->id ? 'selected' : '' }}>{{ $u->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <button type="submit" class="flex-1 sm:flex-initial min-h-[44px] inline-flex items-center justify-center px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white text-xs sm:text-sm font-bold rounded-xl shadow-xs transition cursor-pointer shrink-0">
                            Cari
                        </button>
                        @if (request()->filled('search') || request()->filled('unit_id') || request()->filled('agency_id'))
                            <a href="{{ route('lecturer.monitoring.index', ['tab' => $tab ?? 'active']) }}" class="min-h-[44px] inline-flex items-center justify-center px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs sm:text-sm font-semibold rounded-xl transition text-center shrink-0">Reset</a>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Daftar Mahasiswa Monitoring (Clean Surface) --}}
            <div class="bg-white rounded-2xl shadow-xs overflow-hidden">
                
                <!-- 1. TAMPILAN MOBILE dan TABLET (< 1024px) -->
                <div class="block lg:hidden divide-y divide-slate-100">
                    @forelse ($placements as $placement)
                        @php
                            $student = $placement->application?->user;
                            $profile = $student?->studentProfile;
                            $unit = $placement->application?->unit;
                            $agency = $unit?->agencyProfile ?? $placement->agencyProfile;
                            $totalLog = $placement->logbooks->count();
                            $approvedLog = $placement->logbooks->where('lecturer_status', 'approved')->count();
                            $finalReport = $placement->finalreport;
                            $eval = $placement->evaluation;
                            $hasEval = ($eval?->nilai_akademik ?? 0) > 0 || ($eval?->nilai_dosen ?? 0) > 0;
                            $appStatus = $placement->application?->status;

                            $univ = $eval?->getUniversity() ?? ($student ? app(\App\Services\UniversityResolver::class)->forUser($student) : null);
                            $evalPolicy = \App\Support\EvaluationPolicy::for($univ, $placement);
                            $scheme = $evalPolicy->scheme;
                            $weightLecturer = $evalPolicy->weightLecturer;
                            $isMentorOnly = ($scheme === 'mentor_only' || $weightLecturer === 0);
                            $nilaiDinas = $eval ? ($eval->nilai_pembimbing ?? 0) : 0;
                            $nilaiDpl = $eval ? ($eval->nilai_dosen_calculated ?? ($eval->nilai_akademik ?? 0)) : 0;

                            $latestLog = $placement->logbooks->sortByDesc('date')->first();
                            $daysAgo = $latestLog ? \Carbon\Carbon::parse($latestLog->date)->startOfDay()->diffInDays(now()->startOfDay(), false) : null;
                        @endphp
                        <div class="p-4 space-y-3 hover:bg-slate-50/60 transition">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-2.5 min-w-0 flex-1">
                                    <div class="w-10 h-10 rounded-full bg-slate-100 text-slate-700 font-bold flex items-center justify-center text-xs shrink-0">
                                        {{ strtoupper(substr($student->name ?? 'M', 0, 2)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="font-bold text-base sm:text-sm text-slate-900 leading-snug break-words sm:[overflow-wrap:anywhere]" title="{{ $student->name ?? '-' }}">{{ $student->name ?? '-' }}</p>
                                        @if($placement->application?->group_id && $placement->application?->group)
                                            <div class="mt-0.5">
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                                    Kelompok: {{ $placement->application->group->name }} ({{ $placement->application->role_in_group === 'leader' ? 'Ketua' : 'Anggota' }})
                                                </span>
                                            </div>
                                        @endif
                                        <p class="text-sm sm:text-xs text-slate-500 mt-0.5 break-words sm:[overflow-wrap:anywhere]" title="{{ $profile->nim ?? '-' }} &bull; {{ $profile->major ?? $profile->jurusan ?? '-' }}">{{ $profile->nim ?? '-' }} &bull; {{ $profile->major ?? $profile->jurusan ?? '-' }}</p>
                                    </div>
                                </div>
                                <div class="shrink-0">
                                    <x-status-badge :status="$appStatus" />
                                </div>
                            </div>

                            <div class="bg-slate-50 p-3.5 rounded-xl text-sm sm:text-xs space-y-2">
                                <div class="hidden sm:block text-slate-600">
                                    <span class="text-slate-600 font-medium">Instansi:</span>
                                    <span class="font-semibold text-slate-800">{{ $agency->agency_name ?? '-' }} ({{ $unit->name ?? '-' }})</span>
                                </div>
                                <div class="flex items-center justify-between text-sm sm:text-xs">
                                    <div>
                                        <span class="text-slate-500">Logbook: <strong class="text-slate-800">{{ $approvedLog }} / {{ $totalLog }} ACC</strong></span>
                                        <div class="text-sm sm:text-xs mt-0.5">
                                            @if ($latestLog)
                                                @if ($daysAgo <= 0)
                                                    <span class="text-emerald-700 font-medium">● Aktif hari ini</span>
                                                @elseif ($daysAgo === 1)
                                                    <span class="text-slate-500">● Aktif kemarin</span>
                                                @elseif ($daysAgo <= 4)
                                                    <span class="text-slate-500">● Aktif {{ $daysAgo }} hari lalu</span>
                                                @else
                                                    <span class="text-amber-700 font-semibold">● {{ $daysAgo }} hari belum isi</span>
                                                @endif
                                            @else
                                                <span class="text-slate-600 italic">● Belum ada log</span>
                                            @endif
                                        </div>
                                    </div>
                                    <span class="text-slate-500">Laporan: 
                                        @if ($finalReport)
                                            <x-status-badge type="review" :status="$finalReport->status" />
                                        @else
                                            <span class="text-slate-600 italic">Belum Ada</span>
                                        @endif
                                    </span>
                                </div>
                                <div class="pt-2 border-t border-slate-200/60 flex items-center justify-between text-sm sm:text-xs">
                                    <span class="text-slate-500 font-medium">Evaluasi Nilai:</span>
                                    @if ($isMentorOnly)
                                        <span class="text-slate-600 text-sm sm:text-xs">100% Nilai Dinas ({{ $nilaiDinas > 0 ? $nilaiDinas : 'Menunggu' }})</span>
                                    @else
                                        @if ($hasEval)
                                            <span class="text-blue-700 font-bold bg-blue-50 px-2.5 py-0.5 rounded-md">{{ $nilaiDpl }}/100</span>
                                        @else
                                            <span class="text-amber-700 font-semibold bg-amber-50 px-2.5 py-0.5 rounded-md">Belum Dinilai</span>
                                        @endif
                                    @endif
                                </div>
                            </div>

                            <div class="grid {{ !$isMentorOnly ? 'grid-cols-2' : 'grid-cols-1' }} gap-2 pt-1">
                                <a href="{{ route('lecturer.students.show', $placement->id) }}" 
                                   class="inline-flex items-center justify-center py-2.5 px-3 bg-blue-600 hover:bg-blue-700 text-white sm:bg-blue-50 sm:hover:bg-blue-100 sm:text-blue-700 rounded-xl text-base sm:text-xs font-bold transition text-center min-h-[52px] sm:min-h-[44px]">
                                    Detail
                                </a>
                                @if (!$isMentorOnly)
                                    <a href="{{ route('lecturer.evaluations.create', $placement->id) }}"
                                       class="inline-flex items-center justify-center py-2.5 px-3 {{ $hasEval ? 'bg-amber-600 hover:bg-amber-700' : 'bg-blue-600 hover:bg-blue-700' }} text-white rounded-xl text-base sm:text-xs font-bold transition text-center min-h-[52px] sm:min-h-[44px]">
                                        {{ $hasEval ? 'Ubah Nilai' : 'Input Nilai' }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="py-12 text-center text-slate-600 text-xs">
                            Tidak ditemukan data peserta bimbingan pada tab ini.
                        </div>
                    @endforelse
                </div>

                <!-- 2. TAMPILAN DESKTOP (Tabel Presisi Tanpa Scrollbar Horizontal) -->
                <div class="hidden lg:block w-full">
                    <table class="w-full text-left border-collapse table-fixed">
                        <thead>
                            <tr class="bg-slate-50/75 text-xs font-bold text-slate-600 uppercase tracking-wider">
                                <th class="py-3.5 px-4 w-[24%]">Peserta Magang</th>
                                <th class="py-3.5 px-4 w-[22%]">Instansi dan Unit</th>
                                <th class="py-3.5 px-3 w-[10%] text-center">Status</th>
                                <th class="py-3.5 px-3 w-[11%] text-center">Logbook</th>
                                <th class="py-3.5 px-3 w-[11%] text-center">Laporan Akhir</th>
                                <th class="py-3.5 px-3 w-[12%] text-center">Evaluasi Nilai</th>
                                <th class="py-3.5 px-3 w-[10%] text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse ($placements as $placement)
                                @php
                                    $student = $placement->application?->user;
                                    $profile = $student?->studentProfile;
                                    $unit = $placement->application?->unit;
                                    $agency = $unit?->agencyProfile ?? $placement->agencyProfile;
                                    $totalLog = $placement->logbooks->count();
                                    $approvedLog = $placement->logbooks->where('lecturer_status', 'approved')->count();
                                    $finalReport = $placement->finalreport;
                                    $eval = $placement->evaluation;
                                    $hasEval = ($eval?->nilai_akademik ?? 0) > 0 || ($eval?->nilai_dosen ?? 0) > 0;
                                    $appStatus = $placement->application?->status;

                                    $univ = $eval?->getUniversity() ?? ($student ? app(\App\Services\UniversityResolver::class)->forUser($student) : null);
                                    $evalPolicy = \App\Support\EvaluationPolicy::for($univ, $placement);
                                    $scheme = $evalPolicy->scheme;
                                    $weightLecturer = $evalPolicy->weightLecturer;
                                    $isMentorOnly = ($scheme === 'mentor_only' || $weightLecturer === 0);
                                    $nilaiDinas = $eval ? ($eval->nilai_pembimbing ?? 0) : 0;
                                    $nilaiDpl = $eval ? ($eval->nilai_dosen_calculated ?? ($eval->nilai_akademik ?? 0)) : 0;

                                    $latestLogDesktop = $placement->logbooks->sortByDesc('date')->first();
                                    $daysAgoDesktop = $latestLogDesktop ? \Carbon\Carbon::parse($latestLogDesktop->date)->startOfDay()->diffInDays(now()->startOfDay(), false) : null;
                                @endphp
                                <tr class="hover:bg-slate-50/75 transition-colors">
                                    <td class="py-4 px-4">
                                        <div class="font-bold text-slate-900 leading-snug [overflow-wrap:anywhere]" title="{{ $student->name ?? '-' }}">{{ $student->name ?? '-' }}</div>
                                        @if($placement->application?->group_id && $placement->application?->group)
                                            <div class="mt-0.5 [overflow-wrap:anywhere]">
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                                    Kelompok: {{ $placement->application->group->name }} ({{ $placement->application->role_in_group === 'leader' ? 'Ketua' : 'Anggota' }})
                                                </span>
                                            </div>
                                        @endif
                                        <div class="text-xs text-slate-500 mt-0.5 [overflow-wrap:anywhere]">NIM/NIS: {{ $profile->nim ?? '-' }} &bull; {{ $profile->major ?? $profile->jurusan ?? '-' }}</div>
                                    </td>

                                    <td class="py-4 px-4">
                                        <div class="text-xs font-semibold text-slate-800 [overflow-wrap:anywhere]" title="{{ $agency->agency_name ?? '-' }}">{{ $agency->agency_name ?? '-' }}</div>
                                        <div class="text-xs text-slate-600 mt-0.5 [overflow-wrap:anywhere]" title="{{ $unit->name ?? '-' }}">{{ $unit->name ?? '-' }}</div>
                                    </td>

                                    <td class="py-4 px-3 text-center">
                                        <x-status-badge :status="$appStatus" />
                                    </td>

                                    <td class="py-4 px-3 text-center">
                                        <span class="inline-flex items-center px-2.5 py-0.5 bg-slate-100 text-slate-700 text-xs font-semibold rounded-full">
                                            {{ $approvedLog }} / {{ $totalLog }}
                                        </span>
                                        <div class="text-xs mt-1">
                                            @if ($latestLogDesktop)
                                                @if ($daysAgoDesktop <= 0)
                                                    <span class="text-emerald-700 font-medium whitespace-nowrap">Aktif hari ini</span>
                                                @elseif ($daysAgoDesktop === 1)
                                                    <span class="text-slate-500 whitespace-nowrap">Aktif kemarin</span>
                                                @elseif ($daysAgoDesktop <= 4)
                                                    <span class="text-slate-500 whitespace-nowrap">{{ $daysAgoDesktop }} hari lalu</span>
                                                @else
                                                    <span class="text-amber-700 font-semibold whitespace-nowrap">{{ $daysAgoDesktop }} hari belum isi</span>
                                                @endif
                                            @else
                                                <span class="text-slate-600 italic whitespace-nowrap">Belum ada log</span>
                                            @endif
                                        </div>
                                    </td>

                                    <td class="py-4 px-3 text-center">
                                        @if ($finalReport)
                                            <x-status-badge type="review" :status="$finalReport->status" />
                                        @else
                                            <span class="text-xs text-slate-600 italic">Belum Ada</span>
                                        @endif
                                    </td>

                                    <td class="py-4 px-3 text-center">
                                        @if ($isMentorOnly)
                                            @if ($nilaiDinas > 0)
                                                <div class="inline-flex flex-col items-center">
                                                    <span class="inline-flex items-center px-2 py-0.5 bg-emerald-50 text-emerald-800 text-xs font-bold rounded-md">
                                                        Dinas: {{ $nilaiDinas }}
                                                    </span>
                                                    <span class="text-xs text-slate-600 mt-0.5">100% Nilai Dinas</span>
                                                </div>
                                            @else
                                                <div class="inline-flex flex-col items-center">
                                                    <span class="inline-flex items-center px-2 py-0.5 bg-amber-50 text-amber-700 text-xs font-medium rounded-md">
                                                        Menunggu Dinas
                                                    </span>
                                                </div>
                                            @endif
                                        @else
                                            @if ($hasEval)
                                                <span class="inline-flex items-center px-2.5 py-0.5 bg-blue-50 text-blue-700 text-xs font-bold rounded-md">
                                                    {{ $nilaiDpl }}/100
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 bg-slate-100 text-slate-500 text-xs font-medium rounded-md">
                                                    Belum Dinilai
                                                </span>
                                            @endif
                                        @endif
                                    </td>

                                    <td class="py-4 px-3 text-center">
                                        <div class="inline-flex items-center justify-center gap-1.5 whitespace-nowrap">
                                            <a href="{{ route('lecturer.students.show', $placement->id) }}" 
                                               class="px-3 py-1.5 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-bold rounded-lg transition shrink-0">
                                                Detail
                                            </a>
                                            @if (!$isMentorOnly)
                                                <a href="{{ route('lecturer.evaluations.create', $placement->id) }}" 
                                                   class="px-2.5 py-1.5 {{ $hasEval ? 'bg-amber-600 hover:bg-amber-700' : 'bg-blue-600 hover:bg-blue-700' }} text-white text-xs font-bold rounded-lg transition shrink-0">
                                                    {{ $hasEval ? 'Ubah Nilai' : 'Input Nilai' }}
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-12 text-center text-slate-600 text-xs">
                                        Tidak ditemukan data peserta bimbingan pada tab ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if(method_exists($placements, 'hasPages') && $placements->hasPages())
                    <div class="p-4 bg-slate-50/50">
                        {{ $placements->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
