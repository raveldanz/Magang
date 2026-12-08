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
    $signatureUri = null;
    $stampUri = null;
    if ($sigMode !== 'tte_qr') {
        try {
            $signatureStore = app(\App\Services\Documents\SignatureImageStore::class);
            $signatureUri = $signatureStore->dataUri($signer['signature_path']);
            $stampUri = $signatureStore->dataUri($signer['stamp_path']);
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
            <div style="position: relative; width: 240px; height: 80px; margin: 0 auto;">
@if ($signatureUri)
                <img src="{{ $signatureUri }}" alt="Tanda tangan" style="position: absolute; left: 80px; top: 0; width: 150px; height: 80px; object-fit: contain;">
@endif
@if ($stampUri)
                <img src="{{ $stampUri }}" alt="Stempel" style="position: absolute; left: 20px; top: 0; width: 100px; height: 80px; object-fit: contain;">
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
