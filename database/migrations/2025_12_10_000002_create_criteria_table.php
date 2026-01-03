<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(){
        Schema::create('criteria', function(Blueprint $table){
            $table->id();
            $table->string('name');
            $table->enum('type',['cost','benefit'])->default('benefit');
            $table->timestamps();
        });
    }
    public function down(){ Schema::dropIfExists('criteria'); }
};
