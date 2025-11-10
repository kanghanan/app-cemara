<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('notulens', function (Blueprint $table) {
            $table->unsignedBigInteger('jenis_rapat_id')->nullable()->after('tempat_rapat');
        });
    }

    public function down()
    {
        Schema::table('notulens', function (Blueprint $table) {
            $table->dropColumn('jenis_rapat_id');
        });
    }                                                                                
};
