<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $fillable = ['name','email','password'];

    protected $hidden = ['password','remember_token'];

    public function courses() {
        return $this->belongsToMany(Course::class,'course_user');
    }

    public function taughtCourses() {
        return $this->hasMany(Course::class,'user_id');
    }
}

