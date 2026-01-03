<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Criteria extends Model {
    protected $table = 'criteria'; // <--- FIX WAJIB
    protected $fillable = ['name','type'];
    public function values(){ return $this->hasMany(AlternativeValue::class); }
}
