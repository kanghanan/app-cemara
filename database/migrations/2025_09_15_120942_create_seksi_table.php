<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('seksi', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique(); // Nama seksi, misalnya "Penmad", "Gara Zawa"
            $table->string('keterangan')->nullable(); // Opsional: deskripsi atau tugas seksi
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('seksi');
    }
};
