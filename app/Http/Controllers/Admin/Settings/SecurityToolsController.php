<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Services\Security\DatabaseBackups;
use App\Services\Security\PersonalFileRetention;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Tindakan kategori Keamanan yang bukan sekadar menyimpan nilai: pembersihan berkas pribadi
 * dan cadangan database. Hanya Super Admin (lihat routes/settings-security.php).
 */
final class SecurityToolsController extends Controller
{
    public function purgePersonalFiles(Request $request, PersonalFileRetention $retention): RedirectResponse
    {
        if (! $retention->enabled()) {
            return $this->back('data-pribadi')->with('error', 'Pembersihan berkas pribadi belum diizinkan. Nyalakan dulu di bagian ini lalu simpan.');
        }

        $request->validate(['konfirmasi' => ['accepted']], ['konfirmasi.accepted' => 'Centang pernyataan bahwa berkas yang dihapus tidak dapat dikembalikan.']);

        $result = $retention->purge($request->user());

        return $this->back('data-pribadi')->with('success', sprintf(
            'Berkas pribadi dibersihkan: %d pengajuan, %d profil, %d berkas kelompok (%d berkas dihapus).',
            $result['applications'], $result['profiles'], $result['groups'], $result['files'],
        ));
    }

    public function createBackup(Request $request, DatabaseBackups $backups): RedirectResponse
    {
        try {
            $name = $backups->create(automatic: false);
        } catch (\Throwable $e) {
            report($e);

            return $this->back('cadangan')->with('error', 'Cadangan database gagal dibuat. Periksa log aplikasi.');
        }

        AuditLog::record('DATABASE_BACKUP_MANUAL', 'Keamanan', null, ['berkas' => $name]);

        return $this->back('cadangan')->with('success', "Cadangan database dibuat: {$name}.");
    }

    public function downloadBackup(string $file, DatabaseBackups $backups): BinaryFileResponse
    {
        $path = $backups->path($file);
        abort_unless($path, 404);

        AuditLog::record('DATABASE_BACKUP_DOWNLOAD', 'Keamanan', null, ['berkas' => $file]);

        $response = response()->download($path, $file, [
            'Content-Type' => 'application/sql',
            'X-Content-Type-Options' => 'nosniff',
        ]);
        // Berkas berisi seluruh data: jangan disimpan oleh peramban bersama atau proksi.
        $response->setPrivate();
        $response->headers->addCacheControlDirective('no-store');

        return $response;
    }

    private function back(string $section): RedirectResponse
    {
        return redirect()->route('admin.system_settings.show', ['category' => 'keamanan', 'section' => $section]);
    }
}
