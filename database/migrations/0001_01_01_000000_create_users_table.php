<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Menjalankan migrasi: membuat tabel users dan sessions
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            // Nama lengkap pengguna
            $table->string('name');

            // Username untuk login (harus unik)
            $table->string('username')->unique();

            // Password terenkripsi
            $table->string('password');

            // Role pengguna: admin, pimpinan, sekretaris, notulis, user
            $table->string('role')->default('user');

            // Seksi atau penyelenggara: penma, pais, pdpontren, dll
            $table->string('seksi')->nullable();

            // Token untuk fitur "remember me"
            $table->rememberToken();
            
            // Timestamps: created_at & updated_at
            $table->timestamps();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    // Menghapus tabel jika rollback
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('sessions');
    }
};