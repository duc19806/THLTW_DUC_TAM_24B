<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'name',
        'slug',
        'sort_order',
        'status',
    ];
    protected function casts(): array
    {
        return [
            'status' => 'string',
        ];
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('status', 'active');
    }
}
