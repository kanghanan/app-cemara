<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('seksi', function (Blueprint $table) {
            $table->string('kasi')->nullable()->after('nama');
            $table->string('nip')->nullable()->after('kasi');
        });
    }

    public function down()
    {
        Schema::table('seksi', function (Blueprint $table) {
            $table->dropColumn(['kasi', 'nip']);
        });
    }
};
