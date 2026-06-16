<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Notifications\Notifiable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'status' => 'boolean',
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // JWT
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    // ROLES (MANY TO MANY)
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_roles');
    }

    // FIXED ROLE CHECK (IMPORTANT)
    public function hasRole($roles)
    {
        return $this->roles()->whereIn('code', (array) $roles)->exists();
    }

    public function profile()
    {
        return $this->hasOne(Profile::class);
    }
}