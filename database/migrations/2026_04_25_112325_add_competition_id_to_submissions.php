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
            // Gunakan foreignId agar lebih ringkas dan otomatis jadi unsignedBigInteger
            $table->foreignId('competition_id')->after('user_id')->constrained();
        }
    });
}

public function down()
{
    Schema::table('submissions', function (Blueprint $table) {
        // Hapus foreign key dulu, baru kolomnya
        $table->dropForeign(['competition_id']);
        $table->dropColumn('competition_id');
    });
}
};