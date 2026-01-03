<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Weight extends Model {
    protected $fillable = ['user_input_id','criteria_id','weight'];
    public function criteria(){ return $this->belongsTo(Criteria::class); }
}
