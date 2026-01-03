<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class UserInput extends Model {
    protected $fillable = ['user_id','nama','nim','prodi','fakultas'];
    public function weights(){ return $this->hasMany(Weight::class); }
    public function results(){ return $this->hasMany(Result::class); }
}

