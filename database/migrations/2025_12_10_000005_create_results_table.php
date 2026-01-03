<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(){
        Schema::create('results', function(Blueprint $table){
            $table->id();
            $table->foreignId('user_input_id')->constrained('user_inputs')->onDelete('cascade');
            $table->foreignId('alternative_id')->constrained('alternatives')->onDelete('cascade');
            $table->double('c_value');
            $table->integer('rank');
            $table->timestamps();
        });
    }
    public function down(){ Schema::dropIfExists('results'); }
};
