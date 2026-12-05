<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('course_lessons', function (Blueprint $table) {
            if (! Schema::hasColumn('course_lessons', 'content')) {
                $table->longText('content')->nullable()->after('file_path');
            }
            if (! Schema::hasColumn('course_lessons', 'duration')) {
                $table->unsignedInteger('duration')->default(0)->after('content');
            }
            if (! Schema::hasColumn('course_lessons', 'is_free')) {
                $table->boolean('is_free')->default(false)->after('duration');
            }
            if (! Schema::hasColumn('course_lessons', 'status')) {
                $table->string('status', 20)->default('draft')->after('is_free');
            }
        });

        Schema::table('certificates', function (Blueprint $table) {
            if (! Schema::hasColumn('certificates', 'certificate_code')) {
                $table->string('certificate_code')->nullable()->after('course_id');
            }
            if (Schema::hasColumn('certificates', 'certificate_url')) {
                $table->string('certificate_url')->nullable()->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('course_lessons', function (Blueprint $table) {
            $drop = array_values(array_filter(
                ['content', 'duration', 'is_free', 'status'],
                fn ($col) => Schema::hasColumn('course_lessons', $col)
            ));
            if ($drop) {
                $table->dropColumn($drop);
            }
        });

        Schema::table('certificates', function (Blueprint $table) {
            if (Schema::hasColumn('certificates', 'certificate_code')) {
                $table->dropColumn('certificate_code');
            }
        });
    }
};
