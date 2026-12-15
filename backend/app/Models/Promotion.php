<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    protected $fillable = [
        'code', 'name', 'discount_type', 'discount_value', 'min_order_value',
        'max_discount', 'quantity', 'used_count', 'start_date', 'end_date', 'status',
    ];
    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'discount_value'  => 'decimal:2',
            'min_order_value' => 'decimal:2',
            'max_discount'    => 'decimal:2',
            'quantity'        => 'integer',
            'used_count'      => 'integer',
            'start_date'      => 'datetime',
            'end_date'        => 'datetime',
            'status'          => 'integer',
        ];
    }

    /** Hợp lệ -> null. Không hợp lệ -> câu thông báo lỗi. */
    public function invalidReason(float $subtotal): ?string
    {
        $now = now();

        return match (true) {
            $this->status !== 1          => 'Mã khuyến mãi đã ngừng áp dụng.',
            $now->lt($this->start_date)  => 'Mã khuyến mãi chưa đến thời gian áp dụng.',
            $now->gt($this->end_date)    => 'Mã khuyến mãi đã hết hạn.',
            $this->quantity !== null && $this->used_count >= $this->quantity
                                         => 'Mã khuyến mãi đã hết lượt sử dụng.',
            $subtotal < (float) $this->min_order_value
                => 'Đơn hàng từ '.number_format((float) $this->min_order_value, 0, ',', '.').'đ mới được dùng mã này.',
            default => null,
        };
    }

    /** Số tiền được giảm cho đơn có tạm tính $subtotal */
    public function discountFor(float $subtotal): float
    {
        $discount = $this->discount_type === 'percent'
            ? $subtotal * (float) $this->discount_value / 100
            : (float) $this->discount_value;

        if ($this->max_discount !== null) {
            $discount = min($discount, (float) $this->max_discount); // giảm tối đa
        }

        return round(min($discount, $subtotal)); // không giảm quá tạm tính
    }
}
