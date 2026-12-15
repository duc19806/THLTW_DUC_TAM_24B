<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    public $timestamps = false; // bảng order_items không có created_at, updated_at

    protected $fillable = [
        'order_id',
        'variant_id',
        'product_name_snapshot',
        'variant_name_snapshot',
        'unit_price',
        'quantity',
        'serial_number',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
            'quantity'   => 'integer',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id');
    }
}