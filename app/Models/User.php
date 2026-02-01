<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nisn',
        'name',
        'email',
        'password',
        'role',
        'kelas'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function aspirations()
    {
        return $this->hasMany(Aspiration::class);
    }

    public function feedbacks()
    {
        return $this->hasMany(Feedback::class, 'admin_id');
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isStudent()
    {
        return $this->role === 'siswa';
    }
}