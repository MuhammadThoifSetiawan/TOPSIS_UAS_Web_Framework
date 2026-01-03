<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Alternative extends Model {
    protected $fillable = ['brand', 'model', 'locked'];
    public function values(){ return $this->hasMany(AlternativeValue::class); }
}

