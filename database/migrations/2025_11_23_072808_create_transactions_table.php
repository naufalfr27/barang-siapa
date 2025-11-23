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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Data Midtrans dan invoice
            $table->string('invoice_number')->unique();
            $table->decimal('total_amount', 15, 2);            
            
            // Status pembayaran
            $table->enum('payment_status', ['pending', 'settlement', 'failed', 'expired'])->default('pending');
            
            // Data teknis midtrans
            $table->string('midtrans_transaction_id')->nullable();
            $table->text('payment_token')->nullable();
            $table->string('payment_method')->nullable();

            // FItur blockchain
            $table->string('transaction_hash')->nullable()->unique();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
