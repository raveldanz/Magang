<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('placements', function (Blueprint $table) {
            $table->timestamp('advisor_waived_at')->nullable();
            $table->foreignId('advisor_waived_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('advisor_waived_reason', 500)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('placements', function (Blueprint $table) {
            $table->dropConstrainedForeignId('advisor_waived_by');
            $table->dropColumn(['advisor_waived_at', 'advisor_waived_reason']);
        });
    }
};
