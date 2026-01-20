<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinalQuizAnswers extends Model
{
    protected $fillable = ['learner_id', 'course_id', 'question_id', 'learner_ans'];
}
