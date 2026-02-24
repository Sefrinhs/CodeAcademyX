<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('instructor_applications', function (Blueprint $table) {
            $table->id();

            // data diri
            $table->string('full_name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('expertise_area')->nullable();
            $table->text('bio')->nullable();

            // course planning
            $table->string('planned_course_title');
            $table->string('planned_course_category')->nullable();
            $table->string('planned_course_level')->nullable();
            $table->text('planned_course_description')->nullable();

            // portfolio
            $table->string('portfolio_url')->nullable();

            // status pengajuan
            $table->enum('status', ['pending','approved','rejected'])
                ->default('pending');

            // catatan admin
            $table->text('admin_notes')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('instructor_applications');
    }
};
