<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Database yang dipasang sebelum fitur Dilindungi ada belum punya akun bertanda (kolomnya
 * bernilai awal false). Migrasi sekali jalan ini menandai akun inti yang aktif, sama dengan
 * yang ditandai seeder pada pemasangan baru: Super Admin, Admin Dinas utama (admin tanpa
 * bidang), dan Atasan. Admin bidang, mentor, akun kampus, peserta, dan akun nonaktif
 * tidak disentuh. Pada pemasangan baru tabel users masih kosong, jadi tidak ada yang berubah.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('users') || ! Schema::hasColumn('users', 'is_protected')) {
            return;
        }

        DB::table('users')
            ->where('status', 'active')
            ->where(function ($query) {
                $query->where('role', 'super_admin')
                    ->orWhere('role', 'supervisor')
                    ->orWhere(fn ($admin) => $admin->where('role', 'admin')->whereNull('unit_id'));
            })
            ->where(fn ($query) => $query->whereNull('is_protected')->orWhere('is_protected', false))
            ->update(['is_protected' => true]);
    }

    public function down(): void
    {
        // Sengaja tidak mengembalikan apa pun: setelah migrasi ini Super Admin bisa memasang
        // atau melepas tanda sendiri, sehingga tidak bisa dibedakan mana yang ditandai migrasi.
    }
};
