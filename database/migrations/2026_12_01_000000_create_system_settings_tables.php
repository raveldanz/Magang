<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 150)->unique();
            $table->json('value');
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('system_setting_revisions', function (Blueprint $table) {
            $table->id();
            $table->string('key', 150)->index();
            $table->json('old_value')->nullable();
            $table->json('new_value')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('note', 500)->nullable();
            $table->timestamp('effective_at');
            $table->timestamp('applied_at')->nullable()->index();
            $table->timestamp('cancelled_at')->nullable();
            $table->foreignId('restored_from_id')->nullable()->constrained('system_setting_revisions')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('system_setting_revisions');
        Schema::dropIfExists('system_settings');
    }
};
