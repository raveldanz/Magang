<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Placement;
use App\Models\User;
use Database\Seeders\DataBesarDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Studi kasus sehari-hari dengan data yang lebih banyak: ratusan mahasiswa, pengajuan di semua
 * status, dan ribuan logbook. Halaman utama tiap peran harus tetap terbuka, terpaginasi, dan
 * jumlah kueri tidak ikut membengkak mengikuti jumlah data (bebas N+1).
 */
class DataBesarTest extends TestCase
{
    use RefreshDatabase;

    private const MAHASISWA = 300;

    protected function setUp(): void
    {
        parent::setUp();

        putenv('DATA_BESAR_MAHASISWA='.self::MAHASISWA);
        $_ENV['DATA_BESAR_MAHASISWA'] = (string) self::MAHASISWA;
        $this->seed(DataBesarDemoSeeder::class);
    }

    protected function tearDown(): void
    {
        putenv('DATA_BESAR_MAHASISWA');
        unset($_ENV['DATA_BESAR_MAHASISWA']);

        parent::tearDown();
    }

    /** @return array{0: int, 1: float} jumlah kueri dan waktu (ms) satu permintaan */
    private function measure(callable $request): array
    {
        DB::flushQueryLog();
        DB::enableQueryLog();
        $start = microtime(true);
        $request();
        $ms = (microtime(true) - $start) * 1000;
        $queries = count(DB::getQueryLog());
        DB::disableQueryLog();

        return [$queries, $ms];
    }

    public function test_seeder_menghasilkan_data_besar_di_semua_status(): void
    {
        $this->assertSame(self::MAHASISWA, User::where('email', 'like', '%@'.DataBesarDemoSeeder::EMAIL_DOMAIN)->where('role', 'mahasiswa')->count());
        $this->assertSame(self::MAHASISWA, Application::count());

        $perStatus = Application::query()->select('status', DB::raw('COUNT(*) as jumlah'))->groupBy('status')->pluck('jumlah', 'status');
        foreach (['pending', 'waiting_approval', 'accepted', 'active', 'completed', 'rejected'] as $status) {
            $this->assertGreaterThan(0, (int) ($perStatus[$status] ?? 0), "Status {$status} tidak terisi.");
        }

        $this->assertGreaterThan(2000, DB::table('logbooks')->count());
    }

    public function test_daftar_pengajuan_super_admin_tetap_ringan_dengan_data_besar(): void
    {
        $superAdmin = User::factory()->create(['role' => 'super_admin']);
        $this->actingAs($superAdmin);

        [$queriesPage1, $ms] = $this->measure(fn () => $this->get(route('admin.applications.index'))->assertOk());
        [$queriesPage5] = $this->measure(fn () => $this->get(route('admin.applications.index', ['page' => 5]))->assertOk());

        // Kueri tidak bertambah per baris data (N+1) dan halaman tetap responsif
        $this->assertLessThan(80, $queriesPage1, "Halaman pengajuan menjalankan {$queriesPage1} kueri.");
        $this->assertLessThanOrEqual($queriesPage1 + 5, $queriesPage5);
        $this->assertLessThan(5000, $ms, sprintf('Halaman pengajuan butuh %.0f ms.', $ms));

        $this->get(route('admin.applications.index', ['search' => 'Pratama']))->assertOk();
        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_logbook_mentor_dan_mahasiswa_tetap_terbuka_dengan_ribuan_baris(): void
    {
        $placement = Placement::whereHas('application', fn ($q) => $q->where('status', 'active'))
            ->withCount('logbooks')->orderByDesc('logbooks_count')->firstOrFail();
        $this->assertGreaterThan(10, $placement->logbooks_count);

        $student = $placement->application->user;
        [$studentQueries, $ms] = $this->measure(fn () => $this->actingAs($student)->get(route('student.logbook.index'))->assertOk());
        $this->assertLessThan(80, $studentQueries);
        $this->assertLessThan(5000, $ms);

        $mentor = User::findOrFail($placement->mentor_id);
        [$mentorQueries] = $this->measure(fn () => $this->actingAs($mentor)->get(route('mentor.dashboard'))->assertOk());
        $this->assertLessThan(120, $mentorQueries, "Dashboard mentor menjalankan {$mentorQueries} kueri.");
    }

    public function test_seeder_aman_dijalankan_ulang_tanpa_data_ganda(): void
    {
        $this->seed(DataBesarDemoSeeder::class);

        $this->assertSame(self::MAHASISWA, Application::count());
        $this->assertSame(1, DB::table('agency_profiles')->where('agency_name', DataBesarDemoSeeder::AGENCY_NAME)->count());
    }
}
