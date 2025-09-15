<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('notulens', function (Blueprint $table) {
            $table->longText('isi')->nullable();
        });
    }

    public function down()
    {
        Schema::table('notulens', function (Blueprint $table) {
            $table->dropColumn('isi');
        });
    }
};
