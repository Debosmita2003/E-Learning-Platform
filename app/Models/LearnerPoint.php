<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LearnerPoint extends Model
{
    protected $fillable = ['learner_id', 'course_id', 'chapter_id', 'total_points', 'elegible_for_badge'];
}
