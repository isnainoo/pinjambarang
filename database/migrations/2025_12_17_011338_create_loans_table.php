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
        Schema::create('loans', function (Blueprint $table) {
            $table->id();

            // Relasi
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade'); // Peminjam

            $table->foreignId('item_id')
                  ->constrained('items')
                  ->onDelete('cascade'); // Barang

            // Informasi peminjaman
            $table->date('tanggal_pinjam');
            $table->date('tanggal_kembali')->nullable(); // Belum dikembalikan
            $table->string('status')->default('pending'); // pending, dipinjam, kembali
            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
