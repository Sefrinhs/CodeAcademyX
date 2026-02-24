<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Cleanup lama dinonaktifkan
        // Struktur course_lessons sudah dibenarkan
        // di migration sebelumnya, jadi di sini tidak perlu apa-apa.
    }

    public function down(): void
    {
        // Kosong juga, karena tidak ada perubahan di up()
    }
};
