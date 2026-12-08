<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'slug',
        'category_id',
        'brand_id',
        'description',
        'specs',
        'warranty_months',
        'price',
        'status',
    ];
    protected function casts(): array
    {
        return [
            'category_id'     => 'integer',
            'brand_id'        => 'integer',
            'specs'           => 'array',
            'warranty_months' => 'integer',
            'price'           => 'decimal:2',
            'status'          => 'string',
        ];
    }
    public function scopeActive(Builder $query): void
    {
        $query->where('status', 'active');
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