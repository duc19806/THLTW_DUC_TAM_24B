<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    public $timestamps = false;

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
            'order_id'   => 'integer',
            'variant_id' => 'integer',
            'unit_price' => 'decimal:2',
            'quantity'   => 'integer',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}