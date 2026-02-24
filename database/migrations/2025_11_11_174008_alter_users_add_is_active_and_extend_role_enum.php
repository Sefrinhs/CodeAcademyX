<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Tambah kolom is_active jika belum ada
            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('remember_token');
            }
        });

        // Perluas ENUM role supaya kompatibel dengan nilai lama & baru
        // (admin/instructor/student dari skema awal, serta guru/superadmin dari requirement baru)
        // Catatan: ubah enum via statement SQL (MySQL/MariaDB)
        DB::statement("
            ALTER TABLE `users`
            MODIFY `role` ENUM('student','instructor','admin','guru','superadmin')
            NOT NULL DEFAULT 'student'
        ");
    }

    public function down(): void
    {
        // Kembalikan enum seperti semula (sesuaikan dengan skema awal kamu)
        DB::statement("
            ALTER TABLE `users`
            MODIFY `role` ENUM('admin','instructor','student')
            NOT NULL DEFAULT 'student'
        ");

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'is_active')) {
                $table->dropColumn('is_active');
            }
        });
    }
};
