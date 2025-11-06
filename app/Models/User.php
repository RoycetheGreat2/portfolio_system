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
        'phone',
        'location',
        'objective',
        'education',
        'achievements',
        'technical_skills',
        'personal_skills',
        'profile_image',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'education' => 'array',
            'achievements' => 'array',
            'technical_skills' => 'array',
            'personal_skills' => 'array',
        ];
    }

    // Since fields are directly in users table, return $this as resume
    public function getResumeAttribute()
    {
        return $this;
    }
}