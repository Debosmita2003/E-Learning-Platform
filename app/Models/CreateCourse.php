<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CreateCourse extends Model
{
    protected $fillable = ['creator_id', 'title', 'description', 'duration', 'thumbnail', 'course_content', 'check_badge', 'course_type'];
}
