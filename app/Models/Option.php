<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Option extends Model
{
    protected $fillable = ['course_id', 'question_id', 'chapter_id', 'option_text', 'is_correct'];

    public function question() {
        return $this->belongsTo(Question::class, 'question_id');
    }

    
}
