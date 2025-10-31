<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Un utilisateur peut avoir plusieurs cours (s'il est teacher)
    public function courses()
    {
        return $this->hasMany(Course::class, 'teacher_id');
    }

    // Un utilisateur peut avoir plusieurs inscriptions
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class, 'student_id');
    }

    // Les cours auxquels l'utilisateur est inscrit
    public function enrolledCourses()
    {
        return $this->belongsToMany(Course::class, 'enrollments', 'student_id', 'course_id');
    }
}