<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRating extends Model
{
    protected $fillable = [
        'user_input_id',
        'alternative_id',
        'criteria_id',
        'rating',
        'category'
    ];
}
