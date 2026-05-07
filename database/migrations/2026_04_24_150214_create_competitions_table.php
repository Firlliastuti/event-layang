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
    Schema::create('competitions', function (Blueprint $table) {

        $table->text('description')->nullable();
        $table->string('image')->nullable();

        $table->integer('max_participants')->default(50);

        $table->enum('status', ['open','closed','finished'])->default('open');

        $table->date('start_date')->nullable();
        $table->date('end_date')->nullable();

    });
}

public function down()
{
    Schema::table('competitions', function (Blueprint $table) {

        $table->dropColumn([
            'description',
            'image',
            'max_participants',
            'status',
            'start_date',
            'end_date'
        ]);

    });
}
};
