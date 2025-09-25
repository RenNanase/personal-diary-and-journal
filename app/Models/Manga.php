<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Manga extends Model
{
    protected $fillable = [
         'user_id',
         'title',
         'rating',
         'latest_chapter',
         'current_chapter',
         'sinopsis',
         'comment',
         'picture',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);  //each manga belong to one user
    }
}
