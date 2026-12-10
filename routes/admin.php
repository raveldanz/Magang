<?php

use App\Http\Controllers\Admin\AdvisorWaiverController;
use App\Http\Controllers\Admin\AgencyController as AdminAgencyController;
use App\Http\Controllers\Admin\AgencyProfileController as AdminAgencyProfileController;
use App\Http\Controllers\Admin\ApplicationController as AdminApplicationController;
use App\Http\Controllers\Admin\ApplicationExportController as AdminApplicationExportController;
use App\Http\Controllers\Admin\AuditLogController as AdminAuditLogController;
use App\Http\Controllers\Admin\CertificateController as AdminCertificateController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\GroupDocumentBundleController;
use App\Http\Controllers\Admin\InstitutionSyncController;
use App\Http\Controllers\Admin\LogbookController as AdminLogbookController;
use App\Http\Controllers\Admin\MentorController as AdminMentorController;
use App\Http\Controllers\Admin\PlacementAssignmentController;
use App\Http\Controllers\Admin\Settings\DocumentLogoController;
use App\Http\Controllers\Admin\Settings\DocumentPreviewController;
use App\Http\Controllers\Admin\Settings\InstitutionProbeController;
use App\Http\Controllers\Admin\Settings\SettingsTransferController;
use App\Http\Controllers\Admin\Settings\SignatoryController;
use App\Http\Controllers\Admin\Settings\SystemSettingsController;
use App\Http\Controllers\Admin\UnitController;
use App\Http\Controllers\Admin\UniversityController as AdminUniversityController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\NotificationController;
use App\Settings\SettingRegistry;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Route Khusus Admin (Super Admin & Admin Dinas)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin,super_admin'])->group(function () {
    // Executive Dashboard
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    // Verifikasi Pengajuan Magang
    Route::get('/admin/applications', [AdminApplicationController::class, 'index'])->name('admin.applications.index');
    Route::get('/admin/applications/rekap.csv', AdminApplicationExportController::class)->middleware('throttle:10,1')->name('admin.applications.export');
    Route::post('/admin/applications/sync-status', [AdminApplicationController::class, 'manualSyncStatus'])->name('admin.applications.sync_status');
    Route::post('/admin/applications/bulk-update', [AdminApplicationController::class, 'bulkUpdateStatus'])->name('admin.applications.bulk_update');
    Route::get('/admin/applications/{id}', [AdminApplicationController::class, 'show'])->name('admin.applications.show')->withoutMiddleware(['role:admin,super_admin'])->middleware('role:admin,super_admin,supervisor');
    Route::match(['put', 'patch'], '/admin/applications/{id}', [AdminApplicationController::class, 'updateStatus'])->name('admin.applications.updateStatus')->withoutMiddleware(['role:admin,super_admin'])->middleware('role:admin,super_admin,supervisor');
    Route::get('/admin/groups/{group}/documents/{type}', GroupDocumentBundleController::class)
        ->whereIn('type', ['cv', 'identitas', 'transkrip'])->name('admin.groups.documents')
        ->withoutMiddleware(['role:admin,super_admin'])->middleware('role:admin,super_admin,supervisor');
    Route::get('/admin/groups/{group}/documents/{type}/{application}', [GroupDocumentBundleController::class, 'file'])
        ->whereIn('type', ['cv', 'identitas', 'transkrip'])->whereNumber('application')->name('admin.groups.documents.file')
        ->withoutMiddleware(['role:admin,super_admin'])->middleware('role:admin,super_admin,supervisor');
    Route::match(['put', 'patch'], '/admin/groups/{id}/status', [AdminApplicationController::class, 'updateGroupStatus'])->name('admin.groups.update_status');
    Route::get('/admin/applications/{id}/letter', [AdminApplicationController::class, 'downloadLetter'])->name('admin.applications.letter');
    Route::patch('/admin/applications/{id}/assignment', [PlacementAssignmentController::class, 'update'])->name('admin.applications.assignment');
    Route::post('/admin/placements/{placement}/tanpa-dpl', [AdvisorWaiverController::class, 'store'])->name('admin.placements.advisor_waiver');

    // Review Logbook Mahasiswa
    Route::get('/admin/logbooks', [AdminLogbookController::class, 'index'])->name('admin.logbooks.index');
    Route::get('/admin/logbooks/{id}', [AdminLogbookController::class, 'show'])->name('admin.logbooks.show');
    Route::match(['put', 'patch'], '/admin/logbooks/{id}/review', [AdminLogbookController::class, 'review'])->name('admin.logbooks.review');

    // Penerbitan Sertifikat
    Route::get('/admin/certificates', [AdminCertificateController::class, 'index'])->name('admin.certificates.index');
    Route::get('/admin/certificates/batch-print', [AdminCertificateController::class, 'batchPrint'])->name('admin.certificates.batchPrint');
    Route::get('/admin/certificates/{placementId}/preview', [AdminCertificateController::class, 'show'])->name('admin.certificates.show');
    Route::get('/admin/certificates/{placementId}/generate', [AdminCertificateController::class, 'generate'])->name('admin.certificates.generate');
    Route::get('/admin/certificates/{placementId}/revision', [AdminCertificateController::class, 'revision'])->name('admin.certificates.revision');
    Route::post('/admin/certificates/{placementId}/revision', [AdminCertificateController::class, 'updateRevision'])->name('admin.certificates.updateRevision');
    Route::post('/admin/certificates/theme', [AdminCertificateController::class, 'updateTheme'])->name('admin.certificates.updateTheme');
    Route::post('/admin/certificates/theme/preview', [AdminCertificateController::class, 'previewTheme'])->name('admin.certificates.previewTheme');
    Route::post('/admin/certificates/theme/{id}/activate', [AdminCertificateController::class, 'activateTheme'])->name('admin.certificates.activateTheme');

    // Pengaturan Profil Instansi & TTD Surat
    Route::get('/admin/agency-profile', [AdminAgencyProfileController::class, 'edit'])->name('admin.agency_profile.edit');
    Route::match(['put', 'patch', 'post'], '/admin/agency-profile', [AdminAgencyProfileController::class, 'update'])->name('admin.agency_profile.update');

    // Manajemen Master Unit & Kuota Magang
    Route::resource('/admin/units', UnitController::class)->names('admin.units');
    Route::patch('/admin/units/{id}/quota', [UnitController::class, 'updateQuota'])->name('admin.units.updateQuota');

    // Master Instansi Dinas
    Route::post('/admin/agencies/{id}/create-account', [AdminAgencyController::class, 'createAccount'])->name('admin.agencies.create_account');
    Route::resource('/admin/agencies', AdminAgencyController::class)->names('admin.agencies');

    // Master Pengguna Sistem
    Route::post('/admin/users/bulk-reset-password', [AdminUserController::class, 'bulkResetPassword'])->name('admin.users.bulk_reset_password');
    Route::post('/admin/users/bulk-delete', [AdminUserController::class, 'bulkDelete'])->name('admin.users.bulk_delete');
    Route::post('/admin/users/{id}/reset-password', [AdminUserController::class, 'resetPassword'])->name('admin.users.reset_password');
    Route::post('/admin/users/{id}/approve-advisor', [AdminUserController::class, 'approveAdvisor'])->name('admin.users.approve_advisor');
    Route::post('/admin/users/{id}/protection', [AdminUserController::class, 'toggleProtection'])->name('admin.users.toggle_protection');
    Route::resource('/admin/users', AdminUserController::class)->names('admin.users');

    // Master Perguruan Tinggi (Universitas)
    // Sinkron direktori & usul perubahan (khusus Super Admin; harus sebelum route /admin/universities/{id})
    Route::get('/admin/universities/sync/status', [InstitutionSyncController::class, 'status'])->name('admin.universities.sync.status');
    Route::get('/admin/universities/sync/proposals', [InstitutionSyncController::class, 'proposals'])->name('admin.universities.sync.proposals');
    Route::post('/admin/universities/sync/proposals', [InstitutionSyncController::class, 'decide'])->name('admin.universities.sync.decide');
    Route::post('/admin/universities/sync/proposals/filtered', [InstitutionSyncController::class, 'decideFiltered'])->name('admin.universities.sync.decide_filtered');
    Route::delete('/admin/universities/sync/excluded/{code}', [InstitutionSyncController::class, 'restoreExcluded'])
        ->where('code', '[0-9]{8}')->name('admin.universities.sync.excluded.restore');
    Route::post('/admin/universities/sync', [InstitutionSyncController::class, 'start'])->name('admin.universities.sync.start');
    Route::post('/admin/universities/quick-import', [AdminUniversityController::class, 'quickImport'])->name('admin.universities.quick_import');
    Route::post('/admin/universities/{id}/create-account', [AdminUniversityController::class, 'createAccount'])->name('admin.universities.create_account');
    Route::post('/admin/universities/{id}/verify', [AdminUniversityController::class, 'verify'])->name('admin.universities.verify');
    Route::post('/admin/universities/{id}/merge', [AdminUniversityController::class, 'merge'])->name('admin.universities.merge');
    Route::post('/admin/universities/{id}/dosens', [AdminUniversityController::class, 'storeDosen'])->name('admin.universities.dosens.store');
    Route::post('/admin/universities/{id}/dosens/{dosenId}/reset-password', [AdminUniversityController::class, 'resetDosenPassword'])->name('admin.universities.dosens.reset_password');
    Route::delete('/admin/universities/{id}/dosens/{dosenId}', [AdminUniversityController::class, 'destroyDosen'])->name('admin.universities.dosens.destroy');
    Route::post('/admin/universities/{id}/assign-advisor', [AdminUniversityController::class, 'assignAdvisor'])->name('admin.universities.assign_advisor');
    Route::get('/admin/universities/{id}/export-students', [AdminUniversityController::class, 'exportStudents'])->name('admin.universities.export_students');
    Route::resource('/admin/universities', AdminUniversityController::class)->names('admin.universities');

    // Manajemen Mentor Internal Dinas
    Route::resource('/admin/mentors', AdminMentorController::class)->names('admin.mentors');
    Route::post('/admin/mentors/{id}/reset-password', [AdminMentorController::class, 'resetPassword'])->name('admin.mentors.reset_password');
    Route::post('/admin/mentors/{id}/pindahkan-peserta', [AdminMentorController::class, 'transferStudents'])->name('admin.mentors.transfer_students');

    // Log Audit Aktivitas Sistem
    Route::get('/admin/audit-logs', [AdminAuditLogController::class, 'index'])->name('admin.audit_logs.index');
    Route::get('/admin/audit-trail', [AdminAuditLogController::class, 'index'])->name('admin.audit-logs.index');

    // Pusat Pemberitahuan Super Admin
    Route::get('/admin/notifications', [NotificationController::class, 'index'])->name('admin.notifications.index');

    // Manajemen Feedback & Tiket Masukan (Admin)
    Route::get('/admin/feedbacks', [FeedbackController::class, 'index'])->name('admin.feedbacks.index');
    Route::get('/admin/feedbacks/{id}', [FeedbackController::class, 'show'])->name('admin.feedbacks.show');
    Route::post('/admin/feedbacks/{id}/respond', [FeedbackController::class, 'respond'])->name('admin.feedbacks.respond');
});

/*
|--------------------------------------------------------------------------
| Pengaturan Sistem (hanya Super Admin)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'super_admin'])
    ->prefix('admin/pengaturan-sistem')
    ->name('admin.system_settings.')
    ->group(function () {
        Route::get('/', [SystemSettingsController::class, 'index'])->name('index');
        Route::get('/riwayat', [SystemSettingsController::class, 'history'])->name('history');
        Route::post('/data-institusi/uji-koneksi/{source}', InstitutionProbeController::class)
            ->whereIn('source', ['school', 'college'])->middleware('throttle:10,1')->name('institutions.probe');
        Route::post('/riwayat/{revision}/kembalikan', [SystemSettingsController::class, 'revert'])->name('revert');
        Route::post('/riwayat/{revision}/batal', [SystemSettingsController::class, 'cancel'])->name('cancel');
        Route::post('/tinjau', [SystemSettingsController::class, 'review'])->name('review');
        Route::post('/simpan', [SystemSettingsController::class, 'store'])->name('store');
        Route::get('/ekspor', [SettingsTransferController::class, 'export'])->name('export');
        Route::post('/impor', [SettingsTransferController::class, 'import'])->name('import');
        Route::post('/pejabat', [SignatoryController::class, 'store'])->name('signatories.store');
        Route::put('/pejabat/{signatory}', [SignatoryController::class, 'update'])->name('signatories.update');
        Route::delete('/pejabat/{signatory}', [SignatoryController::class, 'destroy'])->name('signatories.destroy');
        Route::get('/pejabat/{signatory}/gambar/{jenis}', [SignatoryController::class, 'image'])->name('signatories.image');
        Route::post('/logo-kop', [DocumentLogoController::class, 'store'])->name('logo_kop.store');
        Route::put('/logo-kop/{logo}', [DocumentLogoController::class, 'update'])->name('logo_kop.update');
        Route::delete('/logo-kop/{logo}', [DocumentLogoController::class, 'destroy'])->name('logo_kop.destroy');
        Route::post('/logo-kop/urutan', [DocumentLogoController::class, 'reorder'])->name('logo_kop.urutan');
        Route::post('/pratinjau/{document}', DocumentPreviewController::class)->whereIn('document', ['sertifikat', 'surat'])->name('preview');
        Route::get('/{category}/{section?}', [SystemSettingsController::class, 'show'])
            ->whereIn('category', array_column((new SettingRegistry)->categories(), 'slug'))
            ->name('show');
    });
