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
        Schema::table('platform_settings', function (Blueprint $table) {
            $table->string('cert_template_path')->nullable()->after('logo_path');
            $table->string('cert_signature_path')->nullable()->after('cert_template_path');
            $table->string('cert_accent_color')->default('#d4af37')->after('cert_signature_path'); // Gold as default
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('platform_settings', function (Blueprint $table) {
            $table->dropColumn(['cert_template_path', 'cert_signature_path', 'cert_accent_color']);
        });
    }
};
