<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lesson_progress', function (Blueprint $table) {
            $table->id();

            // user yang belajar
            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            // course yang bersangkutan
            $table->foreignId('course_id')
                ->constrained()
                ->cascadeOnDelete();

            // lesson / modul (pastikan nama tabelnya sesuai!)
            $table->foreignId('lesson_id')
                ->constrained('course_lessons')   // <- ganti kalau tabelmu beda
                ->cascadeOnDelete();

            // status selesai
            $table->boolean('is_completed')->default(false);

            // optional: posisi terakhir video (detik), kalau mau diisi nanti
            $table->unsignedInteger('last_position')->nullable();

            // optional: kapan selesai
            $table->timestamp('completed_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lesson_progress');
    }
};
