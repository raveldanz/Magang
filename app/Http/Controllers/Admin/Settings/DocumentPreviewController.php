<?php

namespace App\Http\Controllers\Admin\Settings;

use App\Http\Controllers\Admin\CertificateController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Student\CertificateController as StudentCertificateController;
use App\Models\AgencyProfile;
use App\Models\Application;
use App\Models\StudentProfile;
use App\Models\Unit;
use App\Models\User;
use App\Services\Documents\DocumentSettingsResolver;
use App\Services\Settings\SettingsPage;
use App\Settings\SettingRegistry;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Pratinjau sertifikat/surat dengan isian pengaturan yang BELUM disimpan. Tidak menyimpan pengaturan,
 * tidak membuat salinan dokumen, dan semua penulisan data contoh dibatalkan (rollback).
 */
class DocumentPreviewController extends Controller
{
    public function __construct(
        private readonly SettingsPage $page,
        private readonly SettingRegistry $registry,
        private readonly DocumentSettingsResolver $resolver,
    ) {}

    public function __invoke(Request $request, string $document): View|Response
    {
        abort_unless(in_array($document, ['sertifikat', 'surat'], true), 404);

        try {
            $request->validate(['settings' => ['nullable', 'array']]);
            $overrides = $this->validatedOverrides((array) $request->input('settings', []));
        } catch (ValidationException $e) {
            // Pratinjau tampil di dalam bingkai, jadi galat ditampilkan di situ, bukan dialihkan.
            return $this->message('Pratinjau belum bisa ditampilkan', array_merge(...array_values($e->errors())), 422);
        }

        $user = $request->user();

        return $document === 'sertifikat'
            ? $this->certificate($overrides, $user)
            : $this->letter($overrides);
    }

    /**
     * @param  array<string, mixed>  $input
     * @return array<string, mixed>
     */
    private function validatedOverrides(array $input): array
    {
        $values = $this->page->normalize($input);
        $errors = [];

        foreach ($values as $key => $value) {
            $validator = Validator::make(['v' => $value], ['v' => $this->registry->get($key)->rules]);
            if ($validator->fails()) {
                $errors['settings.'.$key] = $validator->errors()->all();
            }
        }

        if ($errors !== []) {
            throw ValidationException::withMessages($errors);
        }

        return $values;
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function certificate(array $overrides, User $user): View|Response
    {
        $placement = app(CertificateController::class)->samplePlacement(null);
        if ($placement === null) {
            return $this->message('Pratinjau sertifikat belum tersedia', ['Belum ada peserta magang yang lulus untuk dijadikan contoh pratinjau sertifikat.']);
        }

        // getCertificateData dapat menerbitkan nomor/hash atau membuat salinan; dibatalkan agar tidak ada yang tersimpan.
        DB::beginTransaction();
        try {
            $data = StudentCertificateController::getCertificateData($placement->id, $user);
        } finally {
            DB::rollBack();
        }

        // Tema mengikuti tahun penempatan contoh (sudah diisi getCertificateData), sama seperti sertifikat aslinya.
        $data['doc'] = $this->resolver->current('sertifikat', now(), $overrides);
        $data['themePreview'] = true;

        return view('certificates.internship_certificate', $data);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function letter(array $overrides): Response
    {
        $doc = $this->resolver->current('surat', now(), $overrides);

        DB::beginTransaction();
        try {
            $application = Application::with(['user.studentProfile', 'unit.agencyProfile', 'placement.pembimbing', 'placement.mentor'])
                ->where('status', 'accepted')
                ->latest('id')
                ->first() ?? $this->sampleApplication();

            // Dirender di dalam transaksi: token surat yang kosong terisi otomatis saat render, lalu dibatalkan.
            $html = view('letters.acceptance', compact('application', 'doc'))->render();
        } finally {
            DB::rollBack();
        }

        return response($html);
    }

    /**
     * @param  list<string>  $messages
     */
    private function message(string $title, array $messages, int $status = 200): Response
    {
        return response()->view('admin.system-settings.preview-message', compact('title', 'messages'), $status);
    }

    /**
     * Pengajuan contoh fiktif yang tidak disimpan, dipakai bila belum ada pengajuan berstatus diterima.
     */
    private function sampleApplication(): Application
    {
        $user = new User(['name' => 'Peserta Contoh', 'email' => 'contoh@example.test']);
        $profile = new StudentProfile([
            'nim' => '0000000000',
            'jurusan' => 'Manajemen',
            'fakultas' => 'Ekonomi dan Bisnis',
            'universitas' => 'Universitas Contoh',
        ]);
        $user->setRelation('studentProfile', $profile);

        $unit = new Unit(['name' => 'Bidang Contoh']);
        $unit->setRelation('agencyProfile', AgencyProfile::first());

        $application = new Application([
            'status' => 'accepted',
            'start_date' => now()->addMonth()->toDateString(),
            'end_date' => now()->addMonths(3)->toDateString(),
            'letter_number' => '000/000/000/0000',
            'letter_date' => now()->toDateString(),
        ]);
        $application->forceFill(['id' => 0, 'letter_token' => 'CONTOH-TIDAK-TERSIMPAN']);
        $application->setRelation('user', $user);
        $application->setRelation('unit', $unit);

        return $application;
    }
}
