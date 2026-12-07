<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'category_id',
        'brand_id',
        'price',
        'status',
    ];
    protected function casts(): array
    {
        return [
            'category_id' => 'integer',
            'brand_id'    => 'integer',
            'price'       => 'decimal:2',
            'status'      => 'integer',
        ];
    }
    public function scopeActive(Builder $query): void
    {
        $query->where('status', 1);
    }
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
    public function brand()
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }
  
}