<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ReplaceSeksiWithSeksiIdInUsersTable extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('seksi'); // hapus kolom lama
            $table->foreignId('seksi_id')->nullable()->constrained('seksi')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['seksi_id']);
            $table->dropColumn('seksi_id');
            $table->string('seksi')->nullable(); // kembalikan kolom lama
        });
    }
}
