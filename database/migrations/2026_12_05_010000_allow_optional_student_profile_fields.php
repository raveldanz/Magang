<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_profiles', function (Blueprint $table) {
            $table->string('jurusan')->nullable()->change();
            $table->string('phone')->nullable()->change();
        });
    }

    public function down(): void
    {
        if (DB::table('student_profiles')->whereNull('jurusan')->orWhereNull('phone')->exists()) {
            throw new RuntimeException('Lengkapi jurusan dan nomor HP yang kosong sebelum mengembalikan batasan wajib pada basis data.');
        }

        Schema::table('student_profiles', function (Blueprint $table) {
            $table->string('jurusan')->nullable(false)->change();
            $table->string('phone')->nullable(false)->change();
        });
    }
};
