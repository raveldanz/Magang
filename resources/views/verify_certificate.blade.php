<x-guest-layout>
    <x-verify-detail-style />
    @php
        $doc = $doc ?? \App\Services\Documents\DocumentSettings::legacy('sertifikat');
        $ringkas = $doc->verifyDetail === 'ringkas';
        $agency = $placement->application?->unit?->agencyProfile 
            ?? $placement->agencyProfile 
            ?? \App\Models\AgencyProfile::first();
        $govName = $agency->government_name ?? 'Pemerintah Kota Surabaya';
        $agencyName = $agency->agency_name ?? 'Dinas Perpustakaan dan Kearsipan';
        $student = $placement->application?->user;
        $profile = $student?->studentProfile;
        $app = $placement->application;
        $appStatus = $app?->status;
        $rawStatus = $appStatus instanceof \App\Enums\ApplicationStatus ? $appStatus->value : strtolower((string)$appStatus);
        $isCompleted = ($rawStatus === 'completed');
        $isResigned = in_array($rawStatus, ['resigned', 'rejected']);
        // Sertifikat yang belum diterbitkan Admin atau belum disahkan Atasan (menunggu ACC / diminta revisi)
        // belum boleh dinyatakan sah di halaman publik, sama seperti gerbang unduh mahasiswa.
        $certRecord = $placement->certificate;
        $isAwaitingApproval = $isCompleted && (! $certRecord || $certRecord->approval_status !== 'approved');
        if ($isAwaitingApproval) {
            $isCompleted = false;
        }

        $eval = $placement->evaluation;
        // final_score bernilai 0 (bukan null) bila belum dihitung, jadi pakai accessor nilai_akhir
        // yang otomatis menghitung dari nilai dinas + DPL sesuai bobot kampus
        $rataRata = $eval ? (float) $eval->nilai_akhir : 0;
        $gradeThresholds = $doc->gradeThresholds();
        $grade = $eval?->gradeUsing($gradeThresholds) ?? '-';
        if ($grade === '-' && $rataRata > 0) {
            $grade = \App\Support\Grade::letter($rataRata, $gradeThresholds);
        }
    @endphp

    <div class="py-2 sm:py-4 w-full">
        <div class="bg-white overflow-hidden shadow-xl shadow-slate-200/60 rounded-3xl p-5 sm:p-6 border border-slate-200/80 border-t-8 {{ $isCompleted ? 'border-t-emerald-600' : ($isResigned ? 'border-t-rose-600' : 'border-t-amber-500') }}">
            
            <!-- Header Logo / Instansi -->
            <div class="text-center pb-4 border-b border-slate-100">
                <div class="flex items-center justify-center gap-3 mb-2.5">
                    <img src="{{ asset('images/certificates/logo_surabaya.png') }}" alt="Surabaya" class="h-12 w-auto object-contain" onerror="this.onerror=null; this.src='{{ asset('images/logos/surabaya.png') }}';">
                    <div class="h-7 w-px bg-slate-200"></div>
                    <img src="{{ asset('images/certificates/logo_dispusip.png') }}" alt="Dispusip" class="h-12 w-auto object-contain" onerror="this.onerror=null; this.src='{{ asset('images/logos/dispusip.png') }}';">
                </div>
                <h2 class="text-xs font-bold text-slate-600 uppercase tracking-widest">{{ $govName }}</h2>
                <h1 class="text-lg font-black text-slate-900 uppercase tracking-wide mt-0.5">{{ $agencyName }}</h1>
                <p class="text-xs text-slate-500 mt-1">Sistem Informasi Pendaftaran &amp; Sertifikasi Magang Resmi</p>
            </div>

            <!-- Badge Status Verifikasi Sah / Peringatan -->
            @if($isAwaitingApproval)
                <div class="vstatus mt-6 flex items-center space-x-4 bg-amber-50 p-4 rounded-xl border border-amber-200 shadow-xs">
                    <div class="vstatus-icon flex-shrink-0 bg-amber-600 text-white p-3 rounded-full shadow-md">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <span class="vbadge inline-block px-2.5 py-0.5 text-xs font-black bg-amber-200 text-amber-900 rounded-full mb-1">
                            MENUNGGU PENGESAHAN
                        </span>
                        <h3 class="font-extrabold text-amber-950 text-base leading-tight">SERTIFIKAT BELUM DISAHKAN</h3>
                        <p class="text-xs text-amber-800 mt-0.5">Peserta telah menyelesaikan magang, tetapi sertifikat ini masih dalam proses pengesahan oleh pejabat berwenang dan belum berlaku sebagai dokumen resmi.</p>
                    </div>
                </div>
            @elseif($isCompleted)
                <div class="vstatus mt-6 flex items-center space-x-4 bg-emerald-50 p-4 rounded-xl border border-emerald-200 shadow-xs">
                    <div class="vstatus-icon flex-shrink-0 bg-emerald-600 text-white p-3 rounded-full shadow-md">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <span class="vbadge inline-block px-2.5 py-0.5 text-xs font-black bg-emerald-200 text-emerald-900 rounded-full mb-1">
                            TERVERIFIKASI SAH
                        </span>
                        <h3 class="font-extrabold text-emerald-950 text-base leading-tight">SERTIFIKAT KELULUSAN MAGANG RESMI</h3>
                        <p class="text-xs text-emerald-700 mt-0.5">Sertifikat ini diterbitkan secara resmi dan tercatat sah dalam pangkalan data Pemerintah Kota Surabaya.</p>
                    </div>
                </div>
            @elseif($isResigned)
                <div class="vstatus mt-6 flex items-center space-x-4 bg-rose-50 p-4 rounded-xl border border-rose-200 shadow-xs">
                    <div class="vstatus-icon flex-shrink-0 bg-rose-600 text-white p-3 rounded-full shadow-md">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </div>
                    <div>
                        <span class="vbadge inline-block px-2.5 py-0.5 text-xs font-black bg-rose-200 text-rose-900 rounded-full mb-1">
                            DOKUMEN TIDAK BERLAKU
                        </span>
                        <h3 class="font-extrabold text-rose-950 text-base leading-tight">PESERTA MENGUNDURKAN DIRI / DROP OUT</h3>
                        <p class="text-xs text-rose-700 mt-0.5">Peserta Magang telah mengundurkan diri atau dibatalkan dari penempatan magang ini, sehingga tidak ada sertifikat kelulusan yang sah.</p>
                    </div>
                </div>
            @else
                <div class="vstatus mt-6 flex items-center space-x-4 bg-amber-50 p-4 rounded-xl border border-amber-200 shadow-xs">
                    <div class="vstatus-icon flex-shrink-0 bg-amber-600 text-white p-3 rounded-full shadow-md">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </div>
                    <div>
                        <span class="vbadge inline-block px-2.5 py-0.5 text-xs font-black bg-amber-200 text-amber-900 rounded-full mb-1">
                            MAGANG SEDANG BERJALAN / BELUM LULUS
                        </span>
                        <h3 class="font-extrabold text-amber-950 text-base leading-tight">SERTIFIKAT BELUM DITERBITKAN</h3>
                        <p class="text-xs text-amber-800 mt-0.5">Peserta saat ini masih aktif menempuh program magang dan belum menyelesaikan seluruh evaluasi serta laporan akhir.</p>
                    </div>
                </div>
            @endif

            <!-- Detail Informasi Sertifikat -->
            <div class="mt-6">
                <h4 class="font-bold text-gray-800 text-sm uppercase tracking-wider border-b pb-2 mb-3">Detail Informasi Peserta Magang & Penilaian</h4>
                
                
                @php
                    $fmtDate = fn ($d) => $d ? \Carbon\Carbon::parse($d)->locale('id')->translatedFormat('d F Y') : '-';
                @endphp
                <dl class="vlist">
                    <div class="vrow">
                        <dt class="vlabel">Nomor Registrasi</dt>
                        <dd class="vvalue is-accent is-mono">{{ $placement->certificate_number ?? ('SRT/' . date('Y') . '/' . str_pad($placement->id, 4, '0', STR_PAD_LEFT)) }}</dd>
                    </div>
                    @if($placement->certificate_hash)
                        <div class="vrow">
                            <dt class="vlabel">Kode Verifikasi</dt>
                            <dd class="vvalue"><span class="vcode">@foreach (str_split($placement->certificate_hash, 4) as $chunk)<span>{{ $chunk }}</span>@endforeach</span></dd>
                        </div>
                    @endif
                    <div class="vrow">
                        <dt class="vlabel">Nama Peserta Magang</dt>
                        <dd class="vvalue">{{ strtoupper($student->name ?? '-') }}</dd>
                    </div>
                    @unless ($ringkas)
                    <div class="vrow">
                        <dt class="vlabel">{{ $profile?->identityNumberLabel() ?? 'NIM/NIS' }}</dt>
                        <dd class="vvalue is-mono">{{ $profile->nim ?? '-' }}</dd>
                    </div>
                    @endunless
                    <div class="vrow">
                        <dt class="vlabel">{{ $profile?->isSchoolStudent() ? 'Sekolah' : 'Perguruan Tinggi' }}</dt>
                        <dd class="vvalue">{{ $profile->universitas ?? '-' }}<span class="vsub">{{ $profile->jurusan ?? '-' }}</span></dd>
                    </div>
                    <div class="vrow">
                        <dt class="vlabel">Unit Penempatan</dt>
                        <dd class="vvalue is-accent">{{ $placement->application->unit->name ?? '-' }}<span class="vsub">{{ $agencyName }}</span></dd>
                    </div>
                    <div class="vrow">
                        <dt class="vlabel">Periode Magang</dt>
                        <dd class="vvalue">{{ $fmtDate($placement->application->start_date) }} s/d {{ $fmtDate($placement->application->end_date) }}</dd>
                    </div>
                    @unless ($ringkas)
                    <div class="vrow">
                        <dt class="vlabel">Nilai Akhir</dt>
                        <dd class="vvalue is-score">{{ $rataRata }} <span style="font-weight:700">(Predikat: {{ $grade }})</span></dd>
                    </div>
                    @endunless
                    <div class="vrow">
                        <dt class="vlabel">Pembimbing Lapangan</dt>
                        <dd class="vvalue">{{ $placement->mentor->name ?? $placement->pembimbing->name ?? '-' }}</dd>
                    </div>
                    @php
                        $certYear = $placement->application?->end_date ? \Carbon\Carbon::parse($placement->application->end_date)->format('Y') : date('Y');
                        $certTheme = \App\Models\CertificateTheme::getActive((int)$certYear);
                        // Pejabat dan cara pengesahan mengikuti salinan dokumen (Pengaturan Sistem), sama dengan sertifikatnya.
                        $verifySigner = $doc->signer([
                            'name' => $certTheme->signee_name ?: ($agency->signee_name ?? '-'),
                            'position' => $certTheme->signee_position ?: ($agency->signee_position ?? '-'),
                            'rank' => null,
                            'nip' => null,
                            'mandate' => null,
                        ]);
                        $signeeName = $verifySigner['name'] ?: '-';
                        $signeePos = $verifySigner['position'] ?: '-';
                        $verifyMode = $doc->signatureMode();
                        $verifyModeLabel = match ($verifyMode) {
                            'basah' => 'Tanda tangan dan stempel basah',
                            'gabungan' => 'Tanda tangan basah dan TTE',
                            default => 'TTE BSrE Terverifikasi',
                        };
                    @endphp
                    <div class="vrow">
                        <dt class="vlabel">Pejabat Pengesah</dt>
                        <dd class="vvalue">{{ $signeeName }}<span class="vsub">{{ $signeePos }} ({{ $verifyModeLabel }})</span></dd>
                    </div>
                </dl>
            </div>

            <!-- Footer Keamanan -->
            <div class="mt-8 pt-4 border-t border-slate-100 text-center text-xs text-slate-500 space-y-2">
                @if (($verifyMode ?? 'tte_qr') === 'basah')
                    <p>Data di atas sesuai dengan arsip resmi. Sertifikat disahkan dengan tanda tangan dan stempel pejabat.</p>
                @else
                    <p>Dokumen ini telah divalidasi secara elektronik menggunakan Tanda Tangan Elektronik Balai Sertifikasi Elektronik (BSrE).</p>
                @endif
                <p class="font-semibold text-slate-600">© {{ date('Y') }} {{ $agencyName }} {{ $govName }}</p>
                <div class="pt-1">
                    <a href="{{ url('/') }}" class="inline-flex items-center justify-center min-h-[40px] px-3 text-xs font-bold text-blue-600 hover:text-blue-800 rounded-xl hover:bg-blue-50/70 transition">
                        Kembali ke Beranda Portal Magang
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-guest-layout>
