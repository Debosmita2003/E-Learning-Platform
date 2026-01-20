<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentDetails extends Model
{
    protected $fillable = ['course_id', 'learner_id', 'course_type', 'amount'];
}
