<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Member extends Authenticatable
{
    use HasApiTokens;

    protected $fillable = [
        'full_name', 'email', 'password', 'phone', 'address', 'avatar', 'status',
    ];

    protected $hidden = ['password', 'reset_token'];

    protected function casts(): array
    {
        return [
            'password'      => 'hashed', // tự băm bcrypt khi lưu
            'status'        => 'integer',
            'reset_expires' => 'datetime',
        ];
    }

    public function cart(): HasOne
    {
        return $this->hasOne(Cart::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}