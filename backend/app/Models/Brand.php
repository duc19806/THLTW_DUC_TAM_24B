<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Brand extends Model
{
    use SoftDeletes;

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
