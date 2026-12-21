<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Order extends Model
{
    const PENDING   = 'pending';
    const CONFIRMED = 'confirmed';
    const SHIPPING  = 'shipping';
    const COMPLETED = 'completed';
    const CANCELLED = 'cancelled';

    const STATUS_LABELS = [
        self::PENDING   => 'Chưa xác nhận',
        self::CONFIRMED => 'Đã xác nhận',
        self::SHIPPING  => 'Đang giao',
        self::COMPLETED => 'Hoàn tất',
        self::CANCELLED => 'Đã hủy',
    ];

    const NEXT_STATUSES = [
        self::PENDING   => [self::CONFIRMED, self::CANCELLED],
        self::CONFIRMED => [self::SHIPPING, self::CANCELLED],
        self::SHIPPING  => [self::COMPLETED, self::CANCELLED],
        self::COMPLETED => [],
        self::CANCELLED => [],
    ];

    const PAYMENT_METHODS = [
        'COD'           => 'Thanh toán khi nhận hàng',
        'BANK_TRANSFER' => 'Chuyển khoản ngân hàng',
        'VNPAY'         => 'VNPay',
        'MOMO'          => 'Ví MoMo',
    ];

    protected $fillable = [
        'order_code',
        'user_id',
        'shipping_recipient',
        'shipping_phone',
        'shipping_address',
        'promo_code',
        'subtotal',
        'shipping_fee',
        'discount_amount',
        'total_amount',
        'payment_method',
        'payment_status',
        'order_status',
        'status_history',
        'note',
    ];

    protected function casts(): array
    {
        return [
            'user_id'         => 'integer',
            'subtotal'        => 'decimal:2',
            'shipping_fee'    => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'total_amount'    => 'decimal:2',
            'status_history'  => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->order_status] ?? 'Không xác định';
    }

    public function canTransitionTo(string $status): bool
    {
        return in_array($status, self::NEXT_STATUSES[$this->order_status] ?? [], true);
    }

    public static function shippingFeeFor(float $subtotal): float
    {
        $freeFrom = (float) config('shop.free_shipping_from', 500000);
        $fee      = (float) config('shop.shipping_fee', 30000);

        return $subtotal >= $freeFrom ? 0.0 : $fee;
    }

    public static function generateCode(): string
    {
        $prefix = 'DH' . now()->format('ymd');
        $last   = static::where('order_code', 'like', $prefix . '%')->max('order_code');
        $next   = $last ? (int) substr($last, -4) + 1 : 1;

        return $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    public function changeStatus(string $status, ?string $note = null, ?string $changedBy = null): void
    {
        DB::transaction(function () use ($status, $note, $changedBy) {
            if ($status === self::CANCELLED) {
                foreach ($this->items as $item) {
                    if ($item->variant_id) {
                        DB::table('product_variants')
                            ->where('id', $item->variant_id)
                            ->increment('stock_quantity', $item->quantity);
                    }
                }
            }

            $history   = is_array($this->status_history) ? $this->status_history : [];
            $history[] = [
                'status'       => $status,
                'status_label' => self::STATUS_LABELS[$status] ?? $status,
                'note'         => $note,
                'changed_by'   => $changedBy,
                'created_at'   => now()->format('Y-m-d H:i:s'),
            ];

            $data = [
                'order_status'   => $status,
                'status_history' => $history,
            ];

            if ($status === self::COMPLETED) {
                $data['payment_status'] = 'paid';
            }

            $this->update($data);
        });
    }
}