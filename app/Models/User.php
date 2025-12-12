<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use  HasFactory, Notifiable;

protected $fillable = [
    'name',
    'email',
    'password',
    'avatar', 
];

public function getAvatarUrlAttribute()
{
    if ($this->avatar && file_exists(public_path('storage/avatars/' . $this->avatar))) {
        return asset('storage/avatars/' . $this->avatar) . '?v=' . time(); // biar ga kecache
    }
    return asset('images/default-avatar.jpg');
}



    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // INI YANG WAJIB ADA BRO!!!
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
}