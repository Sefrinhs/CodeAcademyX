<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_lessons', function (Blueprint $table) {
            $table->id();

            // Lesson ini milik course mana (opsional tapi berguna)
            $table->foreignId('course_id')
                  ->constrained()
                  ->onDelete('cascade');

            // Lesson ini milik SECTION mana (WAJIB, sesuai error & relasi)
            $table->foreignId('course_section_id')
                  ->constrained('course_sections')
                  ->onDelete('cascade');

            $table->string('title');

            // tipe konten: video / file / text (boleh fleksibel)
            $table->string('type', 20)->default('video');

            // URL video (YouTube / Vimeo / mp4, dll)
            $table->string('video_url')->nullable();

            // path file modul (PDF, PPT, dll) kalau kamu pakai storage
            $table->string('file_path')->nullable();

            // urutan lesson dalam satu section
            $table->unsignedInteger('position')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_lessons');
    }
};
