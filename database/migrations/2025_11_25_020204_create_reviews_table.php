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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            // KUNCI UTAMA: Nempel ke Transaction Detail
            // Kita kasih 'unique()' biar 1 barang cuma bisa 1 kali direview
            $table->foreignId('transaction_detail_id')->unique()->constrained()->onDelete('cascade');
            $table->unsignedTinyInteger('rating'); // Rating dari 1 sampai 5
            $table->text('comment')->nullable(); // Komentar opsional
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
