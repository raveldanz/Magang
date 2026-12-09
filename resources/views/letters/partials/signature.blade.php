@php
    // Blok pengesahan surat penerimaan (bagian 6) sesuai mode pengesahan salinan dokumen:
    // kotak TTE ber-QR (bawaan), tanda tangan basah dengan stempel, atau gabungan (ditambah QR kecil).
    // Tanpa pejabat aktif pada salinan, data penandatangan lama dari profil instansi dipakai apa adanya.
    $sigMode = $doc->signatureMode();
    $signer = $doc->signer([
        'name' => $signeeName,
        'position' => $signeePosition,
        'rank' => 'Pembina Utama Muda / IV/c',
        'nip' => $signeeNip,
        'mandate' => null,
    ]);
    // Gambar dirapikan (latar transparan, tepi kosong dipangkas) lalu ukuran dan letaknya dihitung
    // dari rasio aslinya, supaya tanda tangan utuh dan rapat dengan stempel.
    $sigLayout = null;
    if ($sigMode !== 'tte_qr') {
        try {
            $signatureStore = app(\App\Services\Documents\SignatureImageStore::class);
            $sigLayout = \App\Services\Documents\SignatureBlockLayout::compute(
                $signatureStore->prepared($signer['signature_path']),
                $signatureStore->prepared($signer['stamp_path']),
                stampHeight: 76,
                signatureHeight: 64,
                maxSignatureWidth: 180,
            );
        } catch (\Throwable $e) {
            report($e);
        }
    }
@endphp
@if ($sigMode === 'tte_qr')
        <!-- 6. BAGIAN KOTAK TANDA TANGAN ELEKTRONIK (TTE) STANDAR DISPUSIP / PEMKOT -->
        <div class="tte-container">
            <table class="tte-table">
                <tr>
                    <td class="tte-qr-cell" data-verify-url="{{ $verifyUrl }}">
                        @if(!empty($qrSvg))
                            <div style="width: 65px; height: 65px; display: flex; align-items: center; justify-content: center; margin: 0 auto;">
                                {!! $qrSvg !!}
                            </div>
                        @else
                            {{-- QR lokal gagal dibuat: tampilkan alamat verifikasi sebagai teks --}}
                            <div style="width: 65px; font-size: 6pt; word-break: break-all; color: #333;">Verifikasi: {{ $verifyUrl }}</div>
                        @endif
                    </td>
                    <td class="tte-text-cell">
                        <div style="font-size: 8pt; color: #111; margin-bottom: 2px;">Surat ini Ditandatangani Elektronik Oleh :</div>
@if ($signer['mandate'] !== null)
                        <div>{{ $signer['mandate'] }}</div>
@endif
                        <div style="font-weight: bold; text-transform: uppercase;">{{ $signer['position'] }},</div>
                        <div style="margin-top: 2px; font-size: 9.5pt;"><b><u>{{ $signer['name'] }}</u></b></div>
@if (!empty($signer['rank']))
                        <div>{{ $signer['rank'] }}</div>
@endif
                        @if (!empty($signer['nip']))
                            <div>NIP. {{ $signer['nip'] }}</div>
                        @endif
                        <div style="font-size: 7.5pt; color: #555; margin-top: 3px;">
                            Verifikasi: <a href="{{ $verifyUrl }}" target="_blank" style="color: #0d6efd; text-decoration: none;">{{ $verifyUrl }}</a>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
        <div class="clear-fix"></div>
@else
        <!-- 6. BAGIAN TANDA TANGAN BASAH: STEMPEL DI KIRI MENIMPA SEBAGIAN TANDA TANGAN -->
        <div data-signature-mode="{{ $sigMode }}" style="float: right; width: 340px; margin-top: 6px; text-align: center; font-family: 'Times New Roman', Times, serif; font-size: 10pt; line-height: 1.3;">
@if ($signer['mandate'] !== null)
            <div>{{ $signer['mandate'] }}</div>
@endif
            <div style="font-weight: bold; text-transform: uppercase;">{{ $signer['position'] }},</div>
            <div style="position: relative; width: {{ $sigLayout['width'] ?? 240 }}px; height: {{ max($sigLayout['height'] ?? 0, 40) }}px; margin: 2px auto;">
@if (! empty($sigLayout['signature']))
                <img src="{{ $sigLayout['signature']['uri'] }}" alt="Tanda tangan" style="position: absolute; left: {{ $sigLayout['signature']['left'] }}px; top: {{ $sigLayout['signature']['top'] }}px; width: {{ $sigLayout['signature']['width'] }}px; height: {{ $sigLayout['signature']['height'] }}px;">
@endif
@if (! empty($sigLayout['stamp']))
                <img src="{{ $sigLayout['stamp']['uri'] }}" alt="Stempel" style="position: absolute; left: {{ $sigLayout['stamp']['left'] }}px; top: {{ $sigLayout['stamp']['top'] }}px; width: {{ $sigLayout['stamp']['width'] }}px; height: {{ $sigLayout['stamp']['height'] }}px;">
@endif
            </div>
            <div style="font-weight: bold; text-decoration: underline;">{{ $signer['name'] }}</div>
@if (!empty($signer['rank']))
            <div>{{ $signer['rank'] }}</div>
@endif
@if (!empty($signer['nip']))
            <div>NIP. {{ $signer['nip'] }}</div>
@endif
@if ($sigMode === 'gabungan')
            <table style="margin: 4px auto 0; border-collapse: collapse;">
                <tr>
@if (!empty($qrSvg))
                    <td style="width: 52px; padding: 0 4px 0 0; vertical-align: middle;">
                        <style>.sig-qr svg { display: block; width: 100%; height: 100%; }</style>
                        <div class="sig-qr" aria-label="QR Cek Keaslian" style="width: 48px; height: 48px;">{!! $qrSvg !!}</div>
                    </td>
@endif
                    <td style="vertical-align: middle; text-align: left; font-size: 7pt; color: #555; word-break: break-all;">Cek keaslian: {{ $verifyUrl }}</td>
                </tr>
            </table>
@endif
        </div>
        <div class="clear-fix"></div>
@endif
