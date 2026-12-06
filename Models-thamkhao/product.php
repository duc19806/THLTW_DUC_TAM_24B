<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class product extends Model
{
    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'category_id' => 'integer',
            'brand_id' => 'integer',
            'status' => 'boolean',
            'price' => 'float',
            'stock_quantity' => 'integer',
            
        ];
    }
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function brand()
    {
        return $this->belongsTo(brand::class);
    }
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }
        public function pagination($perPage = 2)
    {
        return $this->paginate($perPage);
    }
}
