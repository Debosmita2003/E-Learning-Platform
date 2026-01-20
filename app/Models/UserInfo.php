<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserInfo extends Authenticatable
{
    protected $table = 'user_infos';
    protected $fillable = ['name', 'email', 'phone', 'password', 'join_as', 'profile_photo'];

    // Mutator to ensure password is always hashed
    public function setPasswordAttribute($value)
    {
        $this->attributes['password'] = bcrypt($value);
    }
}
