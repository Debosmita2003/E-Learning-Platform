<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Learner_Answer extends Model
{
    protected $fillable = ['learner_id', 'course_id', 'chapter_id', 'question_id', 'learner_ans'];
}
