<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(){
        Schema::create('user_inputs', function(Blueprint $table){
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama');
            $table->string('nim');
            $table->string('prodi')->nullable();
            $table->string('fakultas')->nullable();
            $table->timestamps();
        });

        Schema::create('weights', function(Blueprint $table){
            $table->id();
            $table->foreignId('user_input_id')->constrained('user_inputs')->onDelete('cascade');
            $table->foreignId('criteria_id')->constrained('criteria')->onDelete('cascade');
            $table->integer('weight');
            $table->timestamps();
        });
    }
    public function down(){
        Schema::dropIfExists('weights');
        Schema::dropIfExists('user_inputs');
    }
};
