<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Score extends Model
{
    protected $fillable = ['submission_id', 'user_id', 'score', 'comments', 'flagged'];

    #each score belongs to a judge
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}