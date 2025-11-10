<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('jadwals', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->time('waktu');
            $table->string('tempat');
            $table->unsignedBigInteger('jenis_rapat_id')->nullable(); // relasi ke jenis_rapat
            $table->unsignedBigInteger('seksi_id')->nullable()->after('user_id');;       // relasi ke seksi, nullable() aman jika notulen tidak selalu terkait seksi
            $table->text('agenda');
            $table->string('penanggung_jawab');
            $table->timestamps();

            // Foreign Key
            $table->foreign('jenis_rapat_id')->references('id')->on('jenis_rapats')->onDelete('cascade');
            $table->foreign('seksi_id')->references('id')->on('seksi')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwals');
    }
};  