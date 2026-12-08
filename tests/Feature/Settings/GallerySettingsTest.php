<?php

namespace Tests\Feature\Settings;

use App\Models\AgencyProfile;
use App\Models\Application;
use App\Models\InternshipProject;
use App\Models\Placement;
use App\Models\ProjectComment;
use App\Models\Unit;
use App\Models\User;
use App\Services\Settings\SystemSettings;
use App\Support\GalleryPolicy;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class GallerySettingsTest extends TestCase
{
    use RefreshDatabase;

    private User $superAdmin;

    private User $student;

    private Placement $placement;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        $this->superAdmin = User::factory()->create(['role' => 'super_admin', 'agency_profile_id' => null, 'status' => 'active']);
        $this->student = User::factory()->create(['role' => 'mahasiswa', 'status' => 'active']);
        $agency = AgencyProfile::create(['agency_name' => 'Dinas Contoh', 'quota' => 10]);
        $unit = Unit::create(['agency_profile_id' => $agency->id, 'name' => 'Bidang Contoh', 'quota' => 5]);
        $application = Application::create([
            'user_id' => $this->student->id, 'unit_id' => $unit->id, 'status' => 'active',
            'start_date' => now()->subMonths(2)->toDateString(), 'end_date' => now()->addMonth()->toDateString(),
        ]);
        $this->placement = Placement::create([
            'application_id' => $application->id,
            'mentor_id' => User::factory()->create(['role' => 'mentor'])->id,
            'status' => 'active',
        ]);
    }

    private function save(array $changes): void
    {
        app(SystemSettings::class)->save($changes, $this->superAdmin);
    }

    private function project(array $attributes = []): InternshipProject
    {
        return InternshipProject::create($attributes + [
            'placement_id' => $this->placement->id,
            'title' => 'Katalog Digital Perpustakaan Kampung',
            'category' => 'teknologi',
            'is_public' => true,
            'description' => 'Katalog daring untuk taman baca.',
            'community_benefit' => 'Warga mudah mencari buku.',
            'photo_path' => 'internship_projects/sample.jpg',
            'likes_count' => 0,
            'comments_count' => 0,
            'views_count' => 0,
        ]);
    }

    private function storePayload(array $overrides = []): array
    {
        return $overrides + [
            'title' => 'Pojok Baca Keliling',
            'category' => 'buku',
            'is_public' => '1',
            'description' => 'Pojok baca yang berpindah antar kampung.',
            'community_benefit' => 'Anak-anak mendapat bacaan baru tiap pekan.',
            'photo' => UploadedFile::fake()->image('sampul.jpg'),
        ];
    }

    public function test_bawaan_sama_dengan_perilaku_galeri_sebelumnya(): void
    {
        $this->assertSame(GalleryPolicy::MODE_DIRECT, GalleryPolicy::mode());
        $this->assertSame(3, GalleryPolicy::perYear());
        $this->assertTrue(GalleryPolicy::interactionsEnabled());
        $this->assertSame(['teknologi', 'buku', 'media', 'preservasi', 'tata_kelola', 'lainnya'], array_keys(GalleryPolicy::categories()));

        $project = $this->project();
        $this->get(route('public.projects.index'))->assertOk()->assertSee($project->title);
        $this->get(route('projects.show', $project->id))->assertOk()->assertSee('Suka Proyek Ini')->assertSee(route('projects.comments.store', $project->id));

        $this->actingAs($this->superAdmin)
            ->get(route('admin.system_settings.show', ['category' => 'galeri-proyek']))
            ->assertOk()
            ->assertSee('Mode galeri proyek')
            ->assertSee('Daftar kategori proyek');
    }

    public function test_galeri_dimatikan_menutup_halaman_publik_untuk_tamu_saja(): void
    {
        $project = $this->project();
        $this->save(['galeri.mode' => GalleryPolicy::MODE_OFF]);

        $this->get(route('public.projects.index'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('error', GalleryPolicy::OFF_MESSAGE);
        $this->get(route('projects.show', $project->id))->assertRedirect(route('login'));
        $this->get('/')->assertOk()->assertDontSee(route('public.projects.index'));

        $this->actingAs($this->student)->get(route('public.projects.index'))->assertOk()->assertSee($project->title);
        $this->actingAs($this->student)->get(route('projects.show', $project->id))->assertOk();
    }

    public function test_mode_persetujuan_menyimpan_proyek_baru_sebagai_privat_sampai_ditampilkan_admin(): void
    {
        $this->save(['galeri.mode' => GalleryPolicy::MODE_APPROVAL]);

        $this->actingAs($this->student)->get(route('student.projects.create'))
            ->assertOk()
            ->assertSee(GalleryPolicy::APPROVAL_MESSAGE);

        $this->actingAs($this->student)->post(route('student.projects.store'), $this->storePayload())
            ->assertRedirect(route('student.final_report.index'))
            ->assertSessionHas('success', fn (string $message): bool => str_contains($message, GalleryPolicy::APPROVAL_MESSAGE));

        $project = InternshipProject::where('title', 'Pojok Baca Keliling')->firstOrFail();
        $this->assertFalse($project->is_public);

        $update = fn () => $this->actingAs($this->student)->put(route('student.projects.update', $project->id), [
            'title' => 'Pojok Baca Keliling',
            'category' => 'buku',
            'is_public' => '1',
            'description' => 'Pojok baca yang berpindah antar kampung.',
            'community_benefit' => 'Anak-anak mendapat bacaan baru tiap pekan.',
        ]);

        $update()->assertRedirect(route('student.final_report.index'));
        $this->assertFalse($project->fresh()->is_public, 'Peserta tidak bisa menerbitkan sendiri pada mode persetujuan.');

        $this->actingAs($this->superAdmin)->post(route('projects.toggle_visibility', $project->id))->assertRedirect();
        $this->assertTrue($project->fresh()->is_public);

        $update()->assertRedirect(route('student.final_report.index'));
        $this->assertTrue($project->fresh()->is_public, 'Proyek yang sudah disetujui tetap tampil saat diperbarui.');
    }

    public function test_jumlah_proyek_per_tahun_mengikuti_pengaturan(): void
    {
        foreach (range(1, 5) as $i) {
            $this->project(['title' => 'Proyek Tahun Ini '.$i, 'created_at' => now()->startOfYear()->addDays($i)]);
        }

        $this->get(route('public.projects.index'))->assertOk()->assertSee('1–3 dari 5 Karya');

        $this->save(['galeri.per_tahun' => 2]);
        $this->get(route('public.projects.index'))->assertOk()->assertSee('1–2 dari 5 Karya');
    }

    public function test_suka_dan_komentar_dapat_dimatikan_tanpa_menghapus_komentar_lama(): void
    {
        $project = $this->project();
        $comment = ProjectComment::create([
            'internship_project_id' => $project->id,
            'author_name' => 'Warga Lama',
            'comment' => 'Karya yang sangat membantu.',
            'is_guest' => true,
        ]);
        $this->save(['galeri.interaksi' => false]);

        $this->postJson(route('projects.like', $project->id))
            ->assertForbidden()
            ->assertJson(['success' => false, 'message' => GalleryPolicy::INTERACTION_OFF_MESSAGE]);
        $this->post(route('projects.comments.store', $project->id), ['author_name' => 'Tamu', 'comment' => 'Komentar baru'])
            ->assertSessionHas('error', GalleryPolicy::INTERACTION_OFF_MESSAGE);
        $this->postJson(route('projects.comments.like', $comment->id))->assertForbidden();

        $this->assertSame(0, $project->fresh()->likes_count);
        $this->assertDatabaseMissing('project_comments', ['author_name' => 'Tamu']);

        $this->get(route('projects.show', $project->id))
            ->assertOk()
            ->assertDontSee('Suka Proyek Ini')
            ->assertDontSee(route('projects.comments.store', $project->id));

        $this->actingAs($this->superAdmin)->delete(route('projects.comments.destroy', $comment->id))->assertRedirect();
        $this->assertDatabaseMissing('project_comments', ['id' => $comment->id]);
    }

    public function test_daftar_kategori_divalidasi_dan_dipakai_formulir_serta_galeri(): void
    {
        foreach (["teknologi|Teknologi\nbuku|Buku", "lainnya|Lainnya\nlainnya|Lain", "Teknologi Baru|Nama\nlainnya|Lainnya"] as $invalid) {
            try {
                $this->save(['galeri.kategori' => $invalid]);
                $this->fail('Daftar kategori tidak valid seharusnya ditolak: '.$invalid);
            } catch (ValidationException $e) {
                $this->assertArrayHasKey('settings.galeri.kategori', $e->errors());
            }
        }

        $this->save(['galeri.kategori' => "teknologi|Inovasi Digital\narsip_kota|Arsip Kota\nlainnya|Inovasi Lainnya"]);

        $this->assertSame(['teknologi', 'arsip_kota', 'lainnya'], array_keys(GalleryPolicy::categories()));
        $project = $this->project(['category' => 'teknologi']);
        $this->assertSame('Inovasi Digital', $project->category_label);

        $this->get(route('public.projects.index'))->assertOk()->assertSee('Arsip Kota')->assertSee('Inovasi Digital');
        $this->actingAs($this->student)->get(route('student.projects.create'))
            ->assertOk()
            ->assertSee('value="arsip_kota"', false)
            ->assertDontSee('value="preservasi"', false);

        $this->actingAs($this->student)
            ->post(route('student.projects.store'), $this->storePayload(['category' => 'preservasi']))
            ->assertSessionHasErrors('category');

        $this->actingAs($this->student)
            ->post(route('student.projects.store'), $this->storePayload(['category' => 'arsip_kota']))
            ->assertRedirect(route('student.final_report.index'));
        $this->assertSame('arsip_kota', InternshipProject::where('title', 'Pojok Baca Keliling')->value('category'));
    }
}
