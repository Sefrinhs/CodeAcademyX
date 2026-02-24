<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('platform_settings', function (Blueprint $table) {
            $table->id();
            $table->string('platform_name')->default('CodeAkademyX');
            $table->string('default_role')->default('student');
            $table->boolean('enable_public_registration')->default(true);
            $table->boolean('require_course_review')->default(true);

            $table->string('sender_name')->nullable();
            $table->string('sender_address')->nullable();
            $table->string('payment_gateway')->default('midtrans_sandbox');
            $table->string('currency')->default('IDR');
            $table->string('webhook_secret')->nullable();

            $table->string('primary_color')->default('#4c1d95');
            $table->string('logo_path')->nullable(); // untuk simpan path logo

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('platform_settings');
    }
};
