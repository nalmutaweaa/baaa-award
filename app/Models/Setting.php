<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    #true when the admin closed the submissions
    public static function submissionsClosed(): bool
    {
        return static::where('key', 'submissions_closed')->value('value') === '1';
    }
}
