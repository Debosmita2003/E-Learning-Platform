<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnrollData extends Model
{
    protected $fillable = ['course_id', 'learner_id', 'creator_id'];
}
