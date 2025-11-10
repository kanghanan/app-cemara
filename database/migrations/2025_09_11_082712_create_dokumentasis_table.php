<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Menjalankan migrasi: membuat tabel dokumentasis
    public function up(): void
    {
        Schema::create('dokumentasis', function (Blueprint $table) {
            $table->id();

            // Foreign key ke tabel notulen
            $table->foreignId('notulen_id')->constrained()->onDelete('cascade');

            // Path file foto dokumentasi
            $table->string('path');

            // Caption opsional untuk deskripsi foto
            $table->string('nama_file')->nullable();

            $table->timestamps();
        });
    }

    // Menghapus tabel jika rollback
    public function down(): void
    {
        Schema::dropIfExists('dokumentasis');
    }
};