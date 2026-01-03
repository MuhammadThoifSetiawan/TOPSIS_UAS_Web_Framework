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
    Schema::create('user_ratings', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('user_input_id');
        $table->unsignedBigInteger('alternative_id');
        $table->unsignedBigInteger('criteria_id');
        $table->integer('rating'); // 1–5
        $table->string('category'); // Sangat Rendah – Sangat Tinggi
        $table->timestamps();

        $table->foreign('user_input_id')->references('id')->on('user_inputs')->onDelete('cascade');
        $table->foreign('alternative_id')->references('id')->on('alternatives')->onDelete('cascade');
        $table->foreign('criteria_id')->references('id')->on('criteria')->onDelete('cascade');
    });
}

public function down()
{
    Schema::dropIfExists('user_ratings');
}
    
};