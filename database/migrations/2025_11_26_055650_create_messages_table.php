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
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained('conversations')->onDelete('cascade'); // Nempel ke Ruang Chat yang mana?
            $table->foreignId('sender_id')->constrained('users')->onDelete('cascade'); // Siapa yang ngirim pesan ini?
            $table->text('body'); // Isi pesannya
            $table->boolean('is_read')->default(false); // Status dibaca (Opsional, buat fitur centang biru nanti)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
