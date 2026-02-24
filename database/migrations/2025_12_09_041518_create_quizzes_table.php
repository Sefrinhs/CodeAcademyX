<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('quizzes', function (Blueprint $table) {
            $table->id();

            // 1 quiz per lesson
            $table->foreignId('lesson_id')
                ->constrained('course_lessons')
                ->onDelete('cascade');

            $table->string('title')->nullable();
            $table->unsignedInteger('time_limit')->nullable(); // dalam menit (opsional)

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quizzes');
    }
};
