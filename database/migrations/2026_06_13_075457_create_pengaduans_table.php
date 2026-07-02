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
        Schema::create('pengaduans', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel users
            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade');

            // Informasi pengaduan
            $table->string('judul');
            $table->string('kategori');

            // Isi pengaduan
            $table->text('deskripsi');

            // Upload bukti (opsional)
            $table->string('bukti')->nullable();

            // Status pengaduan
            $table->enum('status', [
                'Menunggu',
                'Diproses',
                'Selesai'
            ])->default('Menunggu');

            // Tanggapan admin (opsional)
            $table->text('tanggapan')->nullable();

            // Waktu pembuatan dan update
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaduans');
    }
};
