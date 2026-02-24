<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('course_lessons', function (Blueprint $table) {
            // Tambah kolom course_section_id kalau belum ada
            if (!Schema::hasColumn('course_lessons', 'course_section_id')) {
                $table->foreignId('course_section_id')
                      ->constrained('course_sections')
                      ->onDelete('cascade');
            }

            // Tambah kolom position kalau belum ada
            if (!Schema::hasColumn('course_lessons', 'position')) {
                $table->unsignedInteger('position')->default(0);
            }
        });
    }

    public function down(): void
    {
        Schema::table('course_lessons', function (Blueprint $table) {
            if (Schema::hasColumn('course_lessons', 'course_section_id')) {
                $table->dropForeign(['course_section_id']);
                $table->dropColumn('course_section_id');
            }

            if (Schema::hasColumn('course_lessons', 'position')) {
                $table->dropColumn('position');
            }
        });
    }
};
