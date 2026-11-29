<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Nama dan waktu dicatat agar Super Admin tahu sekolah mana yang diblokir sebelum memulihkannya. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('excluded_school_codes', function (Blueprint $table) {
            $table->string('name')->nullable();
            $table->timestamp('created_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('excluded_school_codes', function (Blueprint $table) {
            $table->dropColumn(['name', 'created_at']);
        });
    }
};
