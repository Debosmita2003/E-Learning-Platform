<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class final_quiz_questions extends Model
{
    protected $fillable = ['question_text', 'course_id', 'points'];
}
