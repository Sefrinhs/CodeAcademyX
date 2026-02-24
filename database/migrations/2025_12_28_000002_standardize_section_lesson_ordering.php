<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Standardize course_sections: rename 'position' to 'sort_order' if exists
        if (Schema::hasColumn('course_sections', 'position')) {
            Schema::table('course_sections', function (Blueprint $table) {
                $table->renameColumn('position', 'sort_order');
            });
        } elseif (!Schema::hasColumn('course_sections', 'sort_order')) {
            Schema::table('course_sections', function (Blueprint $table) {
                $table->integer('sort_order')->default(0)->after('title');
            });
        }

        // Standardize course_lessons: rename 'position' to 'sort_order' if exists
        if (Schema::hasColumn('course_lessons', 'position')) {
            Schema::table('course_lessons', function (Blueprint $table) {
                $table->renameColumn('position', 'sort_order');
            });
        } elseif (!Schema::hasColumn('course_lessons', 'sort_order')) {
            Schema::table('course_lessons', function (Blueprint $table) {
                $table->integer('sort_order')->default(0)->after('course_section_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to 'position'
        if (Schema::hasColumn('course_sections', 'sort_order')) {
            Schema::table('course_sections', function (Blueprint $table) {
                $table->renameColumn('sort_order', 'position');
            });
        }

        if (Schema::hasColumn('course_lessons', 'sort_order')) {
            Schema::table('course_lessons', function (Blueprint $table) {
                $table->renameColumn('sort_order', 'position');
            });
        }
    }
};
