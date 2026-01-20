<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinalQuizPoints extends Model
{
    protected $fillable = ['learner_id', 'course_id', 'total_points', 'elegible_for_certificate'];
}
