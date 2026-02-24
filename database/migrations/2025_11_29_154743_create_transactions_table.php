<?php

// database/migrations/xxxx_xx_xx_create_transactions_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');   // student
            $table->foreignId('course_id')->constrained()->onDelete('cascade'); // course yang dibeli

            $table->string('order_id')->unique();       // order id versi sistem / midtrans
            $table->integer('amount');                  // harga total
            $table->string('payment_type')->nullable(); // bank_transfer, qris, gopay, dll
            $table->string('transaction_status')->default('pending'); // pending, success, failed, expire
            $table->string('fraud_status')->nullable();

            $table->json('payload')->nullable();        // simpan raw response midtrans
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
