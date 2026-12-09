@php
    // Blok pengesahan sertifikat (bagian 5): kota, tanggal, teks a.n., lalu sesuai mode pengesahan
    // salinan dokumen: kotak TTE ber-QR (bawaan), tanda tangan basah dengan stempel, atau gabungan.
    // Tanpa pejabat aktif pada salinan, data penandatangan lama dari tema sertifikat dipakai apa adanya.
    $sigMode = $doc->signatureMode();
    $signer = $doc->signer([
        'name' => $theme->signee_name ?? 'Dra. NOVELIJA, SH',
        'position' => $theme->signee_position ?? 'Sekretaris',
        'rank' => $theme->signee_rank ?? 'PEMBINA TK I',
        'nip' => $theme->signee_nip ?? '197111141992012001',
        'mandate' => $theme->mandate_text ?? 'a.n. Kepala Dinas Perpustakaan dan Kearsipan Kota Surabaya',
    ]);
    $verifyUrl = $verifyUrl ?? null;
    // Gambar dirapikan (latar transparan, tepi kosong dipangkas) lalu ukuran dan letaknya dihitung
    // dari rasio aslinya, supaya tanda tangan utuh dan rapat dengan stempel.
    $sigLayout = null;
    if ($sigMode !== 'tte_qr') {
        try {
            $signatureStore = app(\App\Services\Documents\SignatureImageStore::class);
            $sigLayout = \App\Services\Documents\SignatureBlockLayout::compute(
                $signatureStore->prepared($signer['signature_path']),
                $signatureStore->prepared($signer['stamp_path']),
                stampHeight: 84,
                signatureHeight: 72,
                maxSignatureWidth: 210,
            );
        } catch (\Throwable $e) {
            report($e);
        }
    }
@endphp
            <!-- 5. KOTA TANGGAL & KOTAK TTE ELEKTRONIK RESMI STANDAR BSrE -->
            <div class="mt-2 mb-2 sm:mb-3 flex flex-col items-center">
                <p class="font-cert-body text-xs sm:text-sm md:text-[18px] font-bold text-black">
                    {{ $theme->city ?? 'Surabaya' }}, {{ \Carbon\Carbon::parse($placement->certificate?->issued_at ?? now())->translatedFormat('d F Y') }}
                </p>
@if ($signer['mandate'] !== null)
                <p class="font-cert-body text-xs sm:text-sm md:text-[18px] font-bold text-black mt-0.5">
                    {{ $signer['mandate'] }}
                </p>
@endif
@if ($sigMode === 'tte_qr')

                <!-- Kotak TTE Resmi Standar BSrE / Kominfo -->
                <div class="mt-2.5 flex items-center gap-4 px-3.5 py-2 bg-white border-[1.5px] border-black text-left font-cert-tte" style="width: 480px; max-width: 95%; height: 108px;">

                    <!-- Sisi Kiri Kotak: QR (zona tenang putih, ECC H, lambang Surabaya kecil di tengah) -->
                    <div class="relative w-[88px] h-[88px] shrink-0 bg-white" style="padding: 3px;">
                        <div class="qr-wrap w-full h-full" aria-label="QR Verifikasi Sertifikat">
                            {!! $qrSvg !!}
                        </div>
                        <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
                            <div class="w-[20px] h-[20px] bg-white rounded-full flex items-center justify-center" style="padding: 2px;">
                                <img src="{{ $surabayaLogoUrl }}?v={{ @filemtime(public_path('images/certificates/logo_surabaya.png')) ?: 1 }}"
                                     alt="SBY"
                                     class="w-full h-full object-contain"
                                     onerror="this.onerror=null; this.src='{{ asset('images/certificates/logo_surabaya.png') }}';">
                            </div>
                        </div>
                    </div>

                    <!-- Sisi Kanan Kotak: Teks Penandatanganan Elektronik -->
                    <div class="leading-snug text-black flex-1 min-w-0">
                        <div class="text-[10px] text-black">Ditandatangani secara elektronik oleh:</div>
                        <div class="text-[11px] text-black">{{ $signer['position'] }},</div>
                        <div class="mt-1 font-bold text-[14px] text-black tracking-tight">{{ $signer['name'] }}</div>
@if ($signer['rank'] !== null)
                        <div class="text-[10px] text-black uppercase">{{ $signer['rank'] }}</div>
@endif
@if ($signer['nip'] !== null)
                        <div class="text-[10px] text-black">NIP. {{ $signer['nip'] }}</div>
@endif
                        @if (!empty($verifyUrl))
                            <div class="mt-1 pt-1 border-t border-slate-300 text-[7.5px] leading-tight text-slate-600 font-mono break-all">{{ preg_replace('#^https?://#', '', $verifyUrl) }}</div>
                        @endif
                    </div>

                </div>
@else

                <!-- Pengesahan tanda tangan basah: stempel di kiri menimpa sebagian tanda tangan -->
                <div class="font-cert-body text-black" data-signature-mode="{{ $sigMode }}" style="width: 480px; max-width: 95%; margin-top: 2px; text-align: center; line-height: 1.25;">
                    <div style="font-size: 15px; font-weight: bold;">{{ $signer['position'] }},</div>
@php
    $sigQr = $sigMode === 'gabungan' && ! empty($qrSvg);
    $sigBoxWidth = ($sigLayout['width'] ?? 0) + ($sigQr ? 60 : 0);
    $sigBoxHeight = max($sigLayout['height'] ?? 0, $sigQr ? 48 : 0, 40);
@endphp
                    <div style="position: relative; width: {{ $sigBoxWidth }}px; height: {{ $sigBoxHeight }}px; margin: 2px auto;">
@if (! empty($sigLayout['signature']))
                        <img src="{{ $sigLayout['signature']['uri'] }}" alt="Tanda tangan" style="position: absolute; left: {{ $sigLayout['signature']['left'] }}px; top: {{ $sigLayout['signature']['top'] + intdiv($sigBoxHeight - $sigLayout['height'], 2) }}px; width: {{ $sigLayout['signature']['width'] }}px; height: {{ $sigLayout['signature']['height'] }}px;">
@endif
@if (! empty($sigLayout['stamp']))
                        <img src="{{ $sigLayout['stamp']['uri'] }}" alt="Stempel" style="position: absolute; left: {{ $sigLayout['stamp']['left'] }}px; top: {{ $sigLayout['stamp']['top'] + intdiv($sigBoxHeight - $sigLayout['height'], 2) }}px; width: {{ $sigLayout['stamp']['width'] }}px; height: {{ $sigLayout['stamp']['height'] }}px;">
@endif
@if ($sigQr)
                        <div class="qr-wrap" aria-label="QR Cek Keaslian" style="position: absolute; right: 0; top: {{ intdiv($sigBoxHeight - 48, 2) }}px; width: 48px; height: 48px; background: #ffffff;">{!! $qrSvg !!}</div>
@endif
                    </div>
                    <div style="font-size: 16px; font-weight: bold; text-decoration: underline;">{{ $signer['name'] }}</div>
@if ($signer['rank'] !== null)
                    <div style="font-size: 13px; text-transform: uppercase;">{{ $signer['rank'] }}</div>
@endif
@if ($signer['nip'] !== null)
                    <div style="font-size: 13px;">NIP. {{ $signer['nip'] }}</div>
@endif
@if ($sigMode === 'gabungan' && ! empty($verifyUrl))
                    <div class="font-mono" style="margin-top: 2px; font-size: 8px; color: #475569; word-break: break-all;">Cek keaslian: {{ preg_replace('#^https?://#', '', $verifyUrl) }}</div>
@endif
                </div>
@endif
            </div>
