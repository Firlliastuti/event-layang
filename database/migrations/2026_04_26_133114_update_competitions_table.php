<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
 public function up()
{
    Schema::table('competitions', function (Blueprint $table) {
        $table->string('name')->after('id');
        $table->text('description')->nullable();
        $table->string('image')->nullable();
        $table->integer('max_participants')->default(0);
        $table->enum('status', ['open','closed','finished'])->default('open');
        $table->date('start_date')->nullable();
        $table->date('end_date')->nullable();
        $table->boolean('is_published')->default(false);
    });
}

public function down()
{
    Schema::table('competitions', function (Blueprint $table) {
        $table->dropColumn([
            'name',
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
