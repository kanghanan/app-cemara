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
        Schema::table('notulens', function (Blueprint $table) {
            // Tambah kolom seksi_id
            $table->unsignedBigInteger('seksi_id')->nullable()->after('user_id');

            // Tambah foreign key constraint
            $table->foreign('seksi_id')->references('id')->on('seksi')->onDelete('set null');

            // Hapus kolom lama 'seksi'
            $table->dropColumn('seksi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notulens', function (Blueprint $table) {
            // Hapus foreign key dan kolom seksi_id
            $table->dropForeign(['seksi_id']);
            $table->dropColumn('seksi_id');

            // Tambahkan kembali kolom 'seksi' jika rollback
            $table->string('seksi')->nullable()->after('user_id');
        });
    }
};
