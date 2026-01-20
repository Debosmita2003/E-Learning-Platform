<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = ['course_id', 'chapter_id', 'question_text', 'points'];

        public function options()
    {
        return $this->hasMany(Option::class, 'question_id');
    }

    public function chapter()
    {
        return $this->belongsTo(Chapter::class);
    }

}
