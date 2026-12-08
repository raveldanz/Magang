<?php

namespace Tests\Feature\Settings;

use App\Models\Certificate;
use App\Models\DocumentSnapshot;
use App\Models\InternshipProject;
use App\Models\User;
use App\Services\CertificateIssuance;
use App\Services\Documents\DocumentSettingsResolver;
use App\Services\NotificationService;
use App\Services\Settings\SystemSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\Support\DocumentFixtures;
use Tests\TestCase;

/** E6 (nilai minimum kelulusan) dan B15 tahap 3 (foto serta judul proyek pada transkrip). */
class CertificateCompletionSettingsTest extends TestCase
{
    use DocumentFixtures;
    use RefreshDatabase;

    private User $superAdmin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->superAdmin = User::factory()->create(['role' => 'super_admin', 'agency_profile_id' => null]);
    }

    private function save(array $changes): void
    {
        app(SystemSettings::class)->save($changes, $this->superAdmin);
    }

    public function test_nilai_minimum_menahan_sertifikat_baru_tanpa_mengubah_yang_sudah_terbit(): void
    {
        $placement = Certificate::withoutEvents(fn () => $this->makeCompletedPlacement());
        $placement->evaluation->recordFinalScore(62);
        $placement->evaluation->save();

        $this->save(['penilaian.nilai_minimum' => 70]);
        $application = $placement->application->fresh();
        $this->assertNull($application->minimumScoreBlocker(), 'Sertifikat yang sudah terbit tidak terpengaruh.');
        $this->assertTrue($application->isCertificateEligible());

        $placement->certificate()->delete();
        $application = $placement->application->fresh();
        $this->assertStringContainsString('Nilai akhir 62 di bawah nilai minimum kelulusan 70', (string) $application->minimumScoreBlocker());
        $this->assertFalse($application->isCertificateEligible());
        $this->assertNull(app(CertificateIssuance::class)->issue($placement->id));

        $this->save(['penilaian.nilai_minimum' => 60]);
        $this->assertNull($placement->application->fresh()->minimumScoreBlocker());
        $this->assertNotNull(app(CertificateIssuance::class)->issue($placement->id));
    }

    public function test_peserta_diberi_tahu_alasan_sertifikat_ditahan_dan_cara_mengatasinya(): void
    {
        $placement = Certificate::withoutEvents(fn () => $this->makeCompletedPlacement());
        $placement->certificate()->delete();
        $placement->evaluation->recordFinalScore(62);
        $placement->evaluation->save();
        $student = $placement->application->user;

        // Nilai cukup (bawaan nonaktif): tidak ada panduan, tidak ada notifikasi tahan.
        $this->assertSame([], $placement->application->fresh()->certificateHoldGuide());
        $this->assertNotContains('student_certificate_held', array_column(NotificationService::getNotificationsForUser($student), 'id'));

        $this->save(['penilaian.nilai_minimum' => 70]);
        $guide = $placement->application->fresh()->certificateHoldGuide();
        $this->assertCount(1, $guide);
        $this->assertStringContainsString('sehingga sertifikat ditahan', $guide[0]['reason']);
        $this->assertStringContainsString('dinilai ulang', $guide[0]['action']);

        $held = collect(NotificationService::getNotificationsForUser($student))->firstWhere('id', 'student_certificate_held');
        $this->assertNotNull($held);
        $this->assertStringContainsString('Nilai akhir 62', $held['message']);

        $this->actingAs($student)->get(route('dashboard'))->assertOk()
            ->assertSee('Sertifikat ditahan. Alasan dan cara mengatasinya:')
            ->assertSee('Nilai akhir 62 di bawah nilai minimum kelulusan 70')
            ->assertDontSee('surat keterangan');

        // Nilai mencapai batas setelah dinilai ulang: panduan hilang.
        $placement->evaluation->recordFinalScore(75);
        $placement->evaluation->save();
        $this->assertSame([], $placement->application->fresh()->certificateHoldGuide());
    }

    public function test_bawaan_nilai_minimum_nonaktif(): void
    {
        $placement = Certificate::withoutEvents(fn () => $this->makeCompletedPlacement());
        $placement->certificate()->delete();
        $placement->evaluation->recordFinalScore(20);
        $placement->evaluation->save();

        $this->assertNull($placement->application->fresh()->minimumScoreBlocker());
    }

    public function test_foto_dan_judul_proyek_hanya_tampil_bila_dinyalakan(): void
    {
        Storage::fake('local');
        $placement = Certificate::withoutEvents(fn () => $this->makeCompletedPlacement());
        $profile = $placement->application->user->studentProfile;
        $photo = UploadedFile::fake()->image('foto.jpg', 60, 80)->store('student_photos', 'local');
        $profile->forceFill(['photo' => $photo])->save();
        InternshipProject::create([
            'placement_id' => $placement->id,
            'title' => 'Katalog Arsip Foto Kota Lama',
            'category' => 'preservasi',
            'is_public' => true,
            'description' => 'Digitalisasi foto arsip.',
            'community_benefit' => 'Warga mudah menelusuri sejarah kota.',
            'photo_path' => 'internship_projects/sample.jpg',
        ]);

        $page = fn () => $this->actingAs($this->superAdmin)->get(route('admin.certificates.show', $placement->id))->assertOk();
        $page()->assertDontSee('Katalog Arsip Foto Kota Lama')->assertDontSee('data:image/jpeg;base64', false);

        $this->save(['dokumen.sertifikat.tampil_foto' => true, 'dokumen.sertifikat.tampil_proyek' => true]);
        // Sertifikat sudah terbit dengan salinan pengaturan lama: tetap tanpa foto dan proyek.
        $page()->assertDontSee('Katalog Arsip Foto Kota Lama');

        $placement->refresh();
        $placement->certificate->update(['approval_status' => 'waiting_approval']);
        DocumentSnapshot::query()->delete();
        $settings = app(DocumentSettingsResolver::class)->forCertificate($placement->fresh());
        $this->assertTrue($settings->showPhoto);
        $this->assertTrue($settings->showProject);

        $page()->assertSee('Judul Proyek')->assertSee('Katalog Arsip Foto Kota Lama')->assertSee('data:image/jpeg;base64', false);
    }
}
