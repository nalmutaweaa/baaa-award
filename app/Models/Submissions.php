<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Submissions extends Model
{
    use SoftDeletes;
    protected $table = 'submissions';
    protected $fillable = [
        'full_name',
        'phone',
        'email',
        'cpr',
        'university',
        'college',
        'supervisor_name',
        'research_title',
        'research_path',
        'comment', 
        'presentation_path', 'academic_level', 'submission_type', 'team_members', 'panel',

    ];

    //1 submission can have many scores from different judges
    public function scores()
    {
        return $this->hasMany(Score::class, 'submission_id');
    }
}
