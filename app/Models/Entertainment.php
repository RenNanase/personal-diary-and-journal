<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Entertainment extends Model

{
    protected $fillable = [
        'user_id',
        'title',
        'type',
        'status',
        'rating',
        'comment',
        'sinopsis',
        'current_episode',
        'total_episodes',
        'platform',
        'picture',
        'started_at',
        'finished_at',
    ];
}


