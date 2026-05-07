<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('scores', function (Blueprint $table) {
        $table->unique(['submission_id', 'juri_id']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down()
{
    Schema::table('scores', function (Blueprint $table) {
        $table->dropUnique(['submission_id', 'juri_id']);
    });
}
};
