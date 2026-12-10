<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Penanda akun penting (akun dinas, pejabat, admin utama). Akun bertanda tidak bisa dihapus,
 * diturunkan perannya, dipindah instansi, atau dinonaktifkan sebelum tandanya dilepas Super Admin.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('users', 'is_protected')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_protected')->default(false);
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'is_protected')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('is_protected');
            });
        }
    }
};
