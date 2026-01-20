<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chapter extends Model
{
    protected $fillable = ['course_id', 'chapter_title', 'content', 'check_badge', 'badge'];

    public function questions() {
        return $this->hasMany(Question::class);
    }
    
}
