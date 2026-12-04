<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Settings\ImportSettingsRequest;
use App\Models\AuditLog;
use App\Services\Settings\SettingsPage;
use App\Services\Settings\SettingsTransfer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SettingsTransferController extends Controller
{
    public function __construct(
        private readonly SettingsPage $page,
        private readonly SettingsTransfer $transfer,
    ) {}

    public function export(): View|StreamedResponse
    {
        if (! $this->page->available()) {
            return view('admin.system-settings.unavailable');
        }

        $data = $this->transfer->export();

        AuditLog::record('SYSTEM_SETTING_EXPORT', 'SystemSetting', null, ['count' => count($data['pengaturan'])]);

        return response()->streamDownload(function () use ($data) {
            echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        }, $this->transfer->filename(), [
            'Content-Type' => 'application/json',
        ]);
    }

    public function import(ImportSettingsRequest $request): View|RedirectResponse
    {
        if (! $this->page->available()) {
            return view('admin.system-settings.unavailable');
        }

        try {
            $parsed = $this->transfer->parse($request->file('berkas'));
        } catch (ValidationException $e) {
            // Ringkasan hanya menampilkan galat "berkas", jadi semua pesan disatukan di sana.
            return back()->withErrors(['berkas' => implode(' ', array_merge(...array_values($e->errors())))]);
        }

        if ($parsed['changes'] === [] && $parsed['pejabat'] === []) {
            $message = 'Tidak ada perubahan untuk disimpan.';

            if ($parsed['ignored'] !== []) {
                $message .= ' Kunci tidak dikenal diabaikan: '.implode(', ', $parsed['ignored']).'.';
            }

            return back()->with('success', $message);
        }

        return view('admin.system-settings.review', [
            'nav' => $this->page->navigation(),
            'rows' => $parsed['changes'],
            'ignored' => $parsed['ignored'],
            'pejabat' => $parsed['pejabat'],
            'kategori' => null,
            'bagian' => null,
            'minDate' => now('Asia/Jakarta')->addDay()->format('Y-m-d'),
        ]);
    }
}
