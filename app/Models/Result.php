<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Result extends Model {
    protected $fillable = ['user_input_id','alternative_id','c_value','rank'];
    public function alternative(){ return $this->belongsTo(Alternative::class); }
    public function userInput(){ return $this->belongsTo(UserInput::class); }
}
