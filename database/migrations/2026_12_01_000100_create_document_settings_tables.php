<?php

use App\Models\DocumentLogo;
use App\Models\DocumentSnapshot;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('signatories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('position');
            $table->string('rank')->nullable();
            $table->string('nip')->nullable();
            $table->text('mandate_text')->nullable();
            $table->boolean('is_acting')->default(false);
            $table->json('documents');
            $table->date('starts_on');
            $table->date('ends_on')->nullable();
            $table->string('signature_path')->nullable();
            $table->string('stamp_path')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('document_logos', function (Blueprint $table) {
            $table->id();
            $table->string('document', 20);
            $table->string('source', 10);
            $table->string('path');
            $table->string('alt');
            $table->smallInteger('height_px');
            $table->boolean('separator_before')->default(false);
            $table->smallInteger('sort');
            $table->boolean('visible')->default(true);
            $table->date('starts_on')->nullable();
            $table->date('ends_on')->nullable();
            $table->timestamps();
        });

        Schema::create('document_snapshots', function (Blueprint $table) {
            $table->id();
            $table->string('documentable_type');
            $table->unsignedBigInteger('documentable_id');
            $table->string('kind', 20);
            $table->json('data');
            $table->timestamps();
            $table->unique(['documentable_type', 'documentable_id', 'kind']);
        });

        Schema::create('document_counters', function (Blueprint $table) {
            $table->id();
            $table->string('key', 50);
            $table->smallInteger('year');
            $table->unsignedInteger('last_number')->default(0);
            $table->timestamps();
            $table->unique(['key', 'year']);
        });

        self::seedDefaultLogos();
        self::backfillLegacySnapshots();
    }

    public function down(): void
    {
        Schema::dropIfExists('document_counters');
        Schema::dropIfExists('document_snapshots');
        Schema::dropIfExists('document_logos');
        Schema::dropIfExists('signatories');
    }

    /**
     * Data awal document_logos, identik dengan markup kop di sheets.blade.php saat ini
     * (lihat DocumentLogo::DEFAULTS — dipakai juga oleh salinan "legacy" tanpa membaca DB).
     */
    public static function seedDefaultLogos(): void
    {
        $now = now();
        $rows = [];

        foreach (DocumentLogo::DEFAULTS as $document => $logos) {
            foreach ($logos as $sort => $logo) {
                $rows[] = [
                    'document' => $document,
                    'source' => 'bawaan',
                    'path' => $logo['path'],
                    'alt' => $logo['alt'],
                    'height_px' => $logo['height_px'],
                    'separator_before' => $logo['separator_before'] ?? false,
                    'sort' => $sort,
                    'visible' => true,
                    'starts_on' => null,
                    'ends_on' => null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        foreach (array_chunk($rows, 500) as $chunk) {
            DB::table('document_logos')->insertOrIgnore($chunk);
        }
    }

    /**
     * Salinan "legacy" untuk sertifikat/surat yang sudah terbit sebelum fitur salinan dokumen ada,
     * supaya tidak dianggap belum punya salinan sama sekali. Dipanggil ulang oleh tes (statis, idempotent).
     */
    public static function backfillLegacySnapshots(): void
    {
        $now = now();
        $legacyData = json_encode(['versi' => 1, 'legacy' => true], JSON_UNESCAPED_UNICODE);

        DB::table('certificates')
            ->where('approval_status', 'approved')
            ->orderBy('id')
            ->select('placement_id')
            ->chunk(500, function ($certificates) use ($now, $legacyData) {
                $rows = $certificates->map(fn ($certificate) => [
                    'documentable_type' => DocumentSnapshot::PLACEMENT_MORPH,
                    'documentable_id' => $certificate->placement_id,
                    'kind' => 'sertifikat',
                    'data' => $legacyData,
                    'created_at' => $now,
                    'updated_at' => $now,
                ])->all();

                DB::table('document_snapshots')->insertOrIgnore($rows);
            });

        DB::table('applications')
            ->whereIn('status', ['accepted', 'active', 'completed'])
            ->orderBy('id')
            ->select('id')
            ->chunk(500, function ($applications) use ($now, $legacyData) {
                $rows = $applications->map(fn ($application) => [
                    'documentable_type' => DocumentSnapshot::APPLICATION_MORPH,
                    'documentable_id' => $application->id,
                    'kind' => 'surat',
                    'data' => $legacyData,
                    'created_at' => $now,
                    'updated_at' => $now,
                ])->all();

                DB::table('document_snapshots')->insertOrIgnore($rows);
            });
    }
};
