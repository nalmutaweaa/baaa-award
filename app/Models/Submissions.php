<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Submissions extends Model
{
    protected $fillable = [
        'full_name',
        'phone',
        'email',
        'cpr',
        'university',
        'college',
        'supervisor_name',
        'research_title',
        'research_path'
    ];
}
