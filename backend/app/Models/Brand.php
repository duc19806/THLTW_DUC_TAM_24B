<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    // Ép kiểu dữ liệu khi đọc từ CSDL
    protected function casts(): array
    {
        return [
            'status' => 'integer',
        ];
    }

    // Scope: Brand::active() -> lọc status = 1
    public function scopeActive(Builder $query): void
    {
        $query->where('status', 1);
    }
}
