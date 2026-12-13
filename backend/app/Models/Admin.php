<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Admin extends Authenticatable
{
    use HasApiTokens;

    const UPDATED_AT = null; // bảng admins chỉ có created_at

    protected $fillable = [
        'username', 'password', 'full_name', 'email', 'role', 'status', 'last_login',
    ];

    protected $hidden = ['password'];

    protected function casts(): array
    {
        return [
            'password'   => 'hashed',
            'status'     => 'integer',
            'last_login' => 'datetime',
        ];
    }
}