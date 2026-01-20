<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class final_quiz_options extends Model
{
    protected $fillable = ['question_id', 'course_id', 'option_text', 'is_correct'];
}
