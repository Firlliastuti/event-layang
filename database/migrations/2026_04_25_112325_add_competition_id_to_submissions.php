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
    Schema::table('submissions', function (Blueprint $table) {

        if (!Schema::hasColumn('submissions', 'competition_id')) {
            $table->unsignedBigInteger('competition_id')->after('user_id');
        }

    });
}

    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

    Schema::table('submissions', function (Blueprint $table) {
        $table->dropForeign(['competition_id']);
        $table->dropColumn('competition_id');
    });
}
};