<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('notulens', function (Blueprint $table) {
            $table->foreignId('rapat_id')->nullable()->constrained('rapats')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('notulens', function (Blueprint $table) {
            $table->dropColumn('rapat_id');
        });
    }
};
