<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berita Acara Penilaian Pembimbing - {{ $student->name }} ({{ $profile->nim ?? 'NIM' }})</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Times+New+Roman&family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet" media="print" onload="this.media='all'">

    <!-- Tailwind CSS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @page {
            size: A4 portrait;
            margin: 12mm 15mm 12mm 15mm;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            color: #111827;
            background-color: #f1f5f9;
            line-height: 1.45;
        }

        .paper-container {
            width: 210mm;
            min-height: 297mm;
            padding: 16mm 20mm 16mm 20mm;
            margin: 24px auto;
            background: #ffffff;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            box-sizing: border-box;
            position: relative;
        }

        .kop-border {
            border-bottom: 3px solid #0f172a;
            position: relative;
            margin-top: 8px;
            margin-bottom: 18px;
        }

        .kop-border::after {
            content: "";
            display: block;
            border-bottom: 1px solid #0f172a;
            margin-top: 2px;
        }

        @media screen and (max-width: 860px) {
            .paper-container {
                margin: 0 !important;
            }
        }

        @media print {
            body {
                background: none !important;
                background-color: transparent !important;
            }
            .no-print {
                display: none !important;
            }
            .paper-container {
                margin: 0 !important;
                padding: 0 !important;
                box-shadow: none !important;
                width: 100% !important;
                min-height: auto !important;
            }
        }
    </style>
</head>
<body>

    <!-- TOPBAR AKSI (Hanya tampil di layar monitor / NO PRINT) -->
    <div class="no-print bg-slate-900 text-white px-4 sm:px-6 py-3 flex items-center justify-between gap-3 shadow-md sticky top-0 z-50 font-sans">
        <div class="flex items-center gap-3">
            <a href="{{ route('lecturer.students.show', $placement->id) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-slate-800 hover:bg-slate-700 text-xs font-semibold text-slate-200 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Kembali</span>
            </a>
            <div class="hidden sm:block border-l border-slate-700 pl-3">
                <span class="text-xs text-slate-400 block">Dokumen Resmi Akademik</span>
                <span class="text-xs font-bold text-white">Berita Acara dan Lembar Penilaian Pembimbing</span>
            </div>
        </div>

        <div class="flex items-center gap-2">
            <span class="text-xs text-slate-300 hidden md:inline">Format Standar A4 Kampus</span>
            <button onclick="window.print()" class="inline-flex items-center px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-500 text-white text-xs font-bold transition shadow-xs cursor-pointer">
                Cetak / Simpan PDF
            </button>
        </div>
    </div>

    <!-- WRAPPER UNTUK MOBILE RESPONSIVENESS -->
    <div class="w-full overflow-x-auto py-2 sm:py-6 px-1 sm:px-4 flex justify-center">
        <!-- HALAMAN KERTAS A4 DOKUMEN RESMI -->
        <div class="paper-container shrink-0">

        <!-- KOP SURAT UNIVERSITAS -->
        <div class="flex items-center gap-5">
            <div class="w-20 h-20 shrink-0 flex items-center justify-center">
                @php
                    $hasCustomLogo = $univ && $univ->logo && file_exists(public_path('storage/' . $univ->logo));
                @endphp
                @if ($hasCustomLogo)
                    <img src="{{ asset('storage/' . $univ->logo) }}" alt="Logo Kampus" class="w-20 h-20 object-contain">
                @else
                    <img src="{{ asset('images/default-university.svg') }}" alt="Logo Kampus" class="w-20 h-20 object-contain">
                @endif
            </div>
            <div class="flex-1 text-center font-serif">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700">KEMENTERIAN PENDIDIKAN TINGGI, SAINS, DAN TEKNOLOGI</h3>
                <h1 class="text-xl font-bold uppercase tracking-wide text-slate-950 mt-0.5 leading-tight">
                    {{ $univ->name ?? ($profile->universitas ?? 'INSTITUSI MITRA MAGANG') }}
                </h1>
                <p class="text-xs font-medium text-slate-600 mt-1 leading-snug">
                    Program Studi {{ $profile->jurusan ?? 'Informatika' }} &bull; Fakultas Teknologi Informasi dan Sains Data
                </p>
                <p class="text-[11px] text-slate-500 font-sans mt-0.5">
                    {{ $univ->address ?? 'Kota Surabaya, Jawa Timur, Indonesia' }} &bull; Laman: {{ $univ->website ?? 'https://kemahasiswaan.ac.id' }}
                </p>
            </div>
        </div>

        <div class="kop-border"></div>

        <!-- JUDUL DAN NOMOR BERITA ACARA -->
        <div class="text-center my-3">
            <h2 class="text-base font-bold uppercase tracking-wider underline text-slate-950">
                BERITA ACARA dan LEMBAR PENILAIAN PEMBIMBING
            </h2>
            <p class="text-xs text-slate-600 font-sans mt-1">
                Nomor Dokumen: <span class="font-mono font-semibold">BAP-DP/{{ date('Y') }}/{{ str_pad($placement->id, 4, '0', STR_PAD_LEFT) }}/{{ $profile->nim ?? 'MHS' }}</span>
            </p>
        </div>

        <!-- KATA PENGANTAR RESMI -->
        <p class="text-xs text-justify mt-3 leading-relaxed">
            Pada hari ini telah dilakukan rekapitulasi, telaah karya naskah laporan, dan evaluasi hasil kegiatan program Praktik Kerja Lapangan / Magang Mandiri Berdampak bagi peserta magang berikut:
        </p>

        <!-- 1. IDENTITAS MAHASISWA dan PENEMPATAN -->
        <div class="mt-2.5 bg-slate-50/60 p-3 rounded-lg border border-slate-200 text-xs font-sans">
            <table class="w-full text-left border-collapse">
                <tbody>
                    <tr>
                        <td class="w-40 py-1 font-semibold text-slate-700">Nama Lengkap Peserta Magang</td>
                        <td class="w-3 py-1">:</td>
                        <td class="py-1 font-bold text-slate-900 uppercase">{{ $student->name }}</td>
                    </tr>
                    <tr>
                        <td class="py-1 font-semibold text-slate-700">NIM / NIS</td>
                        <td class="py-1">:</td>
                        <td class="py-1 font-mono font-semibold text-slate-900">{{ $profile->nim ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="py-1 font-semibold text-slate-700">Program Studi / Jurusan</td>
                        <td class="py-1">:</td>
                        <td class="py-1 text-slate-900">{{ $profile->jurusan ?? 'Sistem Informasi' }}</td>
                    </tr>
                    <tr>
                        <td class="py-1 font-semibold text-slate-700">Instansi Mitra Penempatan</td>
                        <td class="py-1">:</td>
                        <td class="py-1 text-slate-900 font-medium">Pemerintah Kota Surabaya &mdash; {{ $agencyProfile->agency_name ?? 'Dinas Perpustakaan dan Kearsipan' }}</td>
                    </tr>
                    <tr>
                        <td class="py-1 font-semibold text-slate-700">Unit Kerja Penempatan</td>
                        <td class="py-1">:</td>
                        <td class="py-1 text-slate-900">{{ $unit->name ?? 'Bidang Pembinaan dan Pengelolaan Perpustakaan' }}</td>
                    </tr>
                    <tr>
                        <td class="py-1 font-semibold text-slate-700">Periode Pelaksanaan Magang</td>
                        <td class="py-1">:</td>
                        <td class="py-1 text-slate-900 font-medium">
                            {{ $placement->application?->start_date ? \Carbon\Carbon::parse($placement->application->start_date)->translatedFormat('d F Y') : '-' }}
                            s/d 
                            {{ $placement->application?->end_date ? \Carbon\Carbon::parse($placement->application->end_date)->translatedFormat('d F Y') : '-' }}
                        </td>
                    </tr>
                    <tr>
                        <td class="py-1 font-semibold text-slate-700">Mentor Lapangan</td>
                        <td class="py-1">:</td>
                        <td class="py-1 text-slate-900">{{ $mentor->name ?? '-' }} (Instansi Kedinasan)</td>
                    </tr>
                    <tr>
                        <td class="py-1 font-semibold text-slate-700">Pembimbing</td>
                        <td class="py-1">:</td>
                        <td class="py-1 font-semibold text-slate-900">{{ $dosen->name ?? '-' }} (Kampus/Sekolah)</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- 2. REKAPITULASI BOBOT dan NILAI AKHIR (DUAL-EVALUATION) -->
        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-950 mt-4 mb-1.5 font-sans border-b border-slate-300 pb-1">
            I. Rincian Komponen Penilaian Akademik dan Lapangan
        </h3>

        @php
            $nilaiDinas = $evaluation?->nilai_pembimbing ?? 0;
            $dosenAspects = $evaluation?->dosen_aspects_list ?? [];
            if (empty($dosenAspects)) {
                $dosenAspects = [
                    ['name' => 'Penguasaan Materi dan Pemecahan Masalah', 'score' => $evaluation?->dosenAspectScore('score_mastery') ?? 0],
                    ['name' => 'Sistematika dan Mutu Naskah Laporan Akhir', 'score' => $evaluation?->dosenAspectScore('score_report') ?? 0],
                    ['name' => 'Sikap, Komunikasi, dan Etika Akademik', 'score' => $evaluation?->dosenAspectScore('score_attitude') ?? 0],
                ];
            }
            $totalDosenAspects = count($dosenAspects);
            $mentorAspects = $evaluation?->mentor_aspects_list ?? [];
            $nilaiDosen = $evaluation?->nilai_dosen_calculated ?? 0;
            $finalScore = $evaluation?->nilai_akhir ?? 0;
            $grade = $evaluation?->grade_calculated ?? '-';
            $predikat = $evaluation?->predikat ?? 'Belum Lengkap';
        @endphp

        <table class="w-full text-xs font-sans border-collapse border border-slate-300 mt-2">
            <thead>
                <tr class="bg-slate-100 text-slate-800 font-bold text-center">
                    <th class="border border-slate-300 py-2 px-2 w-10">No</th>
                    <th class="border border-slate-300 py-2 px-3 text-left">Komponen Penilaian</th>
                    <th class="border border-slate-300 py-2 px-2 w-28">Pemberi Nilai</th>
                    <th class="border border-slate-300 py-2 px-2 w-20">Bobot (%)</th>
                    <th class="border border-slate-300 py-2 px-2 w-24">Skor (0-100)</th>
                    <th class="border border-slate-300 py-2 px-2 w-24">Terbobot</th>
                </tr>
            </thead>
            <tbody>
                <!-- 1. Nilai Lapangan (Mentor) -->
                <tr>
                    <td class="border border-slate-300 py-1.5 text-center font-bold">1</td>
                    <td class="border border-slate-300 py-1.5 px-3">
                        <span class="font-bold text-slate-900 block">Evaluasi Kinerja Teknis Lapangan</span>
                        <span class="text-[11px] text-slate-500">
                            @if (!empty($mentorAspects))
                                {{ implode(', ', array_map(fn($a) => $a['name'] . ' (' . ($a['score'] ?? 0) . ')', $mentorAspects)) }}
                            @else
                                Disiplin ({{ $evaluation?->nilai_disiplin ?? 0 }}), Kinerja ({{ $evaluation?->nilai_kinerja ?? 0 }}), Pelaporan Teknis ({{ $evaluation?->nilai_laporan ?? 0 }})
                            @endif
                        </span>
                    </td>
                    <td class="border border-slate-300 py-1.5 text-center text-slate-700">Mentor Lapangan Dinas</td>
                    <td class="border border-slate-300 py-1.5 text-center font-semibold">{{ $weightMentor }}%</td>
                    <td class="border border-slate-300 py-1.5 text-center font-bold text-slate-800">{{ number_format($nilaiDinas, 2) }}</td>
                    <td class="border border-slate-300 py-1.5 text-center font-bold text-slate-900">
                        {{ number_format(($weightMentor / 100) * $nilaiDinas, 2) }}
                    </td>
                </tr>

                {{-- 2. Nilai Akademik (DPL) Dinamis Sesuai Aspek Kampus --}}
                @foreach ($dosenAspects as $idx => $aspect)
                    @php
                        $letterIndex = chr(97 + $idx); // a, b, c, d...
                    @endphp
                    <tr>
                        @if ($idx === 0)
                            <td class="border border-slate-300 py-1.5 text-center font-bold" rowspan="{{ $totalDosenAspects }}">2</td>
                        @endif
                        <td class="border border-slate-300 py-1.5 px-3">
                            <span class="font-semibold text-slate-800">{{ $letterIndex }}. {{ $aspect['name'] }}</span>
                        </td>
                        @if ($idx === 0)
                            <td class="border border-slate-300 py-1.5 text-center text-slate-700" rowspan="{{ $totalDosenAspects }}">Pembimbing</td>
                            <td class="border border-slate-300 py-1.5 text-center font-semibold" rowspan="{{ $totalDosenAspects }}">{{ $weightLecturer }}%</td>
                        @endif
                        <td class="border border-slate-300 py-1.5 text-center text-slate-800">{{ number_format((float)($aspect['score'] ?? 0), 1) }}</td>
                        @if ($idx === 0)
                            <td class="border border-slate-300 py-1.5 text-center font-bold text-slate-900" rowspan="{{ $totalDosenAspects }}">
                                {{ number_format(($weightLecturer / 100) * $nilaiDosen, 2) }}
                            </td>
                        @endif
                    </tr>
                @endforeach

                {{-- Rata-rata Dosen Pembimbing --}}
                <tr class="bg-slate-50/75 font-semibold text-slate-800">
                    <td colspan="4" class="border border-slate-300 py-1.5 px-3 text-right">Rata-Rata Penilaian Akademik Pembimbing:</td>
                    <td class="border border-slate-300 py-1.5 text-center font-bold text-blue-900">{{ number_format($nilaiDosen, 2) }}</td>
                    <td class="border border-slate-300 py-1.5 text-center">-</td>
                </tr>

                <!-- NILAI TOTAL AKHIR -->
                <tr class="bg-slate-200/80 font-bold text-slate-950 text-sm">
                    <td colspan="4" class="border border-slate-400 py-2 px-3 text-right uppercase">Nilai Akhir Kumulatif Peserta Magang:</td>
                    <td colspan="2" class="border border-slate-400 py-2 text-center text-base font-black text-blue-900">
                        {{ number_format($finalScore, 2) }} &nbsp;
                        <span class="text-sm font-extrabold text-slate-800">({{ $grade }})</span>
                    </td>
                </tr>
            </tbody>
        </table>

        {{-- 3. KETERANGAN dan CATATAN EVALUASI AKADEMIK DPL --}}
        <div class="mt-3 grid grid-cols-1 md:grid-cols-2 gap-3 text-xs font-sans">
            <div class="p-3 bg-slate-50 border border-slate-200 rounded-lg space-y-1">
                <span class="font-bold text-slate-800 block uppercase tracking-wider text-[11px]">Status Dokumen dan Verifikasi:</span>
                <p class="text-slate-700">
                    &bull; Status Naskah Laporan: <strong class="{{ optional($finalReport)->status === 'approved' ? 'text-emerald-700' : 'text-amber-700' }} uppercase">{{ \App\Enums\ReviewStatus::resolve(optional($finalReport)->status)?->localizedLabel() ?? 'Belum Lengkap' }}</strong>
                </p>
                <p class="text-slate-700">
                    &bull; Riwayat Sesi Konsultasi Pembimbing: <strong>{{ $consultations->count() }} Sesi Bimbingan Tercatat</strong>
                </p>
                <p class="text-slate-700">
                    &bull; Predikat Kelulusan: <strong class="text-blue-800">{{ $predikat }}</strong>
                </p>
            </div>

            <div class="p-3 bg-slate-50 border border-slate-200 rounded-lg">
                <span class="font-bold text-slate-800 block uppercase tracking-wider text-[11px]">Catatan / Rekomendasi Pembimbing:</span>
                <p class="text-slate-700 italic mt-0.5 leading-relaxed">
                    "{{ $evaluation?->catatan_dosen ?? ($evaluation?->catatan ?? 'Peserta Magang telah menyelesaikan program magang mandiri dengan dedikasi dan kinerja akademik yang sangat baik.') }}"
                </p>
            </div>
        </div>

        <!-- 4. PENGESAHAN TANDA TANGAN (3 SISI DENGAN LAYOUT QR IDENTIK SERTIFIKAT MAGANG) -->
        @php
            $certificateHash = $placement?->ensureCertificateHash();
            $verifyCertificateUrl = $certificateHash ? \App\Support\PublicUrl::route('verify.certificate', $certificateHash) : null;
            $verifyHost = parse_url(url('/'), PHP_URL_HOST) . (parse_url(url('/'), PHP_URL_PORT) ? ':' . parse_url(url('/'), PHP_URL_PORT) : '');
            $codeGroups = $placement?->certificate_hash ? str_split($placement->verification_code, 20) : [];
            $qrSvg = null;
            if ($verifyCertificateUrl && class_exists(\SimpleSoftwareIO\QrCode\Facades\QrCode::class)) {
                try {
                    $qrSvg = (string) \SimpleSoftwareIO\QrCode\Facades\QrCode::size(68)->margin(0)->generate($verifyCertificateUrl);
                } catch (\Throwable $e) {
                    $qrSvg = null;
                }
            }
        @endphp
        <div class="mt-6 font-sans text-xs">
            <div class="grid grid-cols-3 gap-4 items-end text-center">
                <!-- Kolom 1 (Kiri): Pembimbing Lapangan Dinas / Instansi -->
                <div>
                    <p class="text-slate-500 font-medium text-[10.5px]">Mengetahui,</p>
                    <p class="font-bold text-slate-800 text-xs mt-0.5">Pembimbing Lapangan (Instansi)</p>
                    <p class="text-[10px] text-slate-500 truncate">{{ $agencyProfile->agency_name ?? 'Pemerintah Kota Surabaya' }}</p>

                    <div class="h-12 flex items-center justify-center my-0.5">
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-md border border-emerald-800/25 bg-emerald-50/60 text-emerald-900/80 text-[8.5px] font-bold uppercase tracking-wider">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            Ditandatangani Secara Elektronik
                        </span>
                    </div>

                    <div class="border-t border-slate-400/60 pt-1 max-w-[200px] mx-auto">
                        <p class="font-bold text-slate-900 text-xs">{{ $mentor->name ?? '-' }}</p>
                        <p class="text-[9.5px] text-slate-500">NIP: {{ $mentor->nip ?? '-' }}</p>
                    </div>
                </div>

                <!-- Kolom 2 (Tengah): QR Code Validasi Keaslian Dokumen Digital (Identik Sertifikat Magang) -->
                <div class="flex flex-col items-center justify-end" data-verify-url="{{ $verifyCertificateUrl }}">
                    <p class="text-[8.5px] font-bold text-slate-800 uppercase tracking-wider mb-1">Verifikasi Keaslian Dokumen</p>
                    <div class="p-1 bg-white border border-slate-300 rounded-md shadow-2xs">
                        @if (!empty($qrSvg))
                            <div class="w-[68px] h-[68px] flex items-center justify-center [&>svg]:w-full [&>svg]:h-full" aria-label="QR Verifikasi Dokumen">{!! $qrSvg !!}</div>
                        @else
                            {{-- QR lokal tidak tersedia: verifikasi tetap bisa lewat tautan dan kode di bawah --}}
                            <div class="w-[68px] h-[68px] flex items-center justify-center text-[7px] text-slate-500 text-center leading-tight">QR tidak tersedia</div>
                        @endif
                    </div>
                    <p class="text-[8px] text-slate-500 mt-1 leading-snug">
                        Pindai QR atau buka <a href="{{ $verifyCertificateUrl }}" target="_blank" class="font-semibold text-slate-700 hover:underline">{{ $verifyHost }}/verify-certificate/{{ $certificateHash }}</a>
                    </p>
                    @if (!empty($codeGroups))
                        <p class="text-[7.5px] text-slate-500 mt-0.5 leading-snug">Kode Verifikasi:</p>
                        <p class="text-[8px] font-mono font-bold text-slate-800 tracking-wide leading-snug select-all">
                            @foreach ($codeGroups as $line){{ trim($line, '-') }}@if (!$loop->last)<br>@endif @endforeach
                        </p>
                    @endif
                </div>

                {{-- Kolom 3 (kanan): Dosen Pembimbing --}}
                <div>
                    <p class="text-slate-500 font-medium text-[10.5px]">Surabaya, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
                    <p class="font-bold text-slate-800 text-xs mt-0.5">Pembimbing</p>
                    <p class="text-[10px] text-slate-500 truncate">{{ $univ->name ?? ($profile->universitas ?? 'Kampus/Sekolah') }}</p>

                    <div class="h-12 flex items-center justify-center my-0.5">
                        <span class="inline-flex items-center gap-1 px-2 py-1 rounded-md border border-blue-800/25 bg-blue-50/60 text-blue-900/80 text-[8.5px] font-bold uppercase tracking-wider">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            Ditandatangani Secara Elektronik
                        </span>
                    </div>

                    <div class="border-t border-slate-400/60 pt-1 max-w-[200px] mx-auto">
                        <p class="font-bold text-slate-900 text-xs">{{ $dosen->name ?? '-' }}</p>
                        <p class="text-[9.5px] text-slate-500">NIDN/NIP: {{ $dosen->nip ?? '-' }}</p>
                    </div>
                </div>
            </div>

            <!-- Footer Legalitas Dokumen Elektronik -->
            <div class="mt-6 pt-3 border-t border-slate-200 text-[10px] text-slate-400 text-center leading-relaxed">
                <p>Dokumen Berita Acara Penilaian ini diterbitkan secara sah melalui Sistem Informasi Manajemen Magang dan telah diverifikasi secara elektronik berdasarkan UU ITE No. 11 Tahun 2008 Pasal 5 Ayat 1.</p>
            </div>
        </div>

    </div>
    </div>

    @include('partials.sheet-fit', ['selector' => '.paper-container'])
</body>
</html>
