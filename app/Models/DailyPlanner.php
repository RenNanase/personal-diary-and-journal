<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyPlanner extends Model
{
    protected $fillable = [
         'user_id',
         'date',
         'tif',
         'ryd',
         'tst',
         'stress_level',
         'wht',
         'tia',
         'grateful_for',
         'reflections',
         'wmma',
         'ta',
         'silmt'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);  //each daily planner belong to one user
    }
}
