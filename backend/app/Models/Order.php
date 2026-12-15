<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Order extends Model
{
    protected $fillable = [
        'order_code', 'member_id', 'receiver_name', 'receiver_phone', 'receiver_email',
        'receiver_address', 'note', 'subtotal', 'promotion_id', 'discount', 'shipping_fee',
        'total', 'payment_method', 'payment_status', 'status',
    ];
    // ----- Trạng thái xử lý (cột status) -----
    const PENDING    = 0; // Chờ xác nhận
    const CONFIRMED  = 1; // Đã xác nhận
    const SHIPPING   = 2; // Đang giao
    const COMPLETED  = 3; // Hoàn tất
    const CANCELLED  = 4; // Đã hủy

    const STATUS_LABELS = [
        self::PENDING   => 'Chờ xác nhận',
        self::CONFIRMED => 'Đã xác nhận',
        self::SHIPPING  => 'Đang giao',
        self::COMPLETED => 'Hoàn tất',
        self::CANCELLED => 'Đã hủy',
    ];

    /** Từ mỗi trạng thái được phép chuyển sang những trạng thái nào */
    const NEXT_STATUSES = [
        self::PENDING   => [self::CONFIRMED, self::CANCELLED],
        self::CONFIRMED => [self::SHIPPING, self::CANCELLED],
        self::SHIPPING  => [self::COMPLETED, self::CANCELLED],
        self::COMPLETED => [],
        self::CANCELLED => [],
    ];

    // ----- Phương thức thanh toán (cột payment_method) -----
    // Bản cơ bản chỉ dùng COD; bản FULL bổ sung 'banking', 'momo'
    const PAYMENT_METHODS = [
        'COD' => 'Thanh toán khi nhận hàng',
    ];

    protected function casts(): array
    {
        return [
            'member_id'      => 'integer',
            'subtotal'       => 'decimal:2',
            'discount'       => 'decimal:2',
            'shipping_fee'   => 'decimal:2',
            'total'          => 'decimal:2',
            'payment_status' => 'integer',
            'status'         => 'integer',
        ];
    }

    // ----- Quan hệ -----
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function promotion(): BelongsTo
    {
        return $this->belongsTo(Promotion::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class)->orderBy('id');
    }

    // ----- Hàm tiện ích -----
    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? 'Không xác định';
    }

    public function canTransitionTo(int $status): bool
    {
        return in_array($status, self::NEXT_STATUSES[$this->status] ?? [], true);
    }

    /** Phí vận chuyển theo tạm tính (đọc từ config/shop.php) */
    public static function shippingFeeFor(float $subtotal): float
    {
        return $subtotal >= config('shop.free_shipping_from') ? 0 : (float) config('shop.shipping_fee');
    }

    /** Sinh mã đơn: DH + yymmdd + số thứ tự 4 chữ số trong ngày. VD: DH2611300001 */
    public static function generateCode(): string
    {
        $prefix = 'DH'.now()->format('ymd');
        $last   = static::where('order_code', 'like', $prefix.'%')->max('order_code');
        $next   = $last ? (int) substr($last, -4) + 1 : 1;

        return $prefix.str_pad($next, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Đổi trạng thái + ghi lịch sử. Hủy đơn thì hoàn tồn kho và hoàn lượt dùng mã.
     * $adminId = null nghĩa là do khách/thành viên thực hiện.
     */
    public function changeStatus(int $status, ?string $note = null, ?int $adminId = null): void
    {
        DB::transaction(function () use ($status, $note, $adminId) {
            if ($status === self::CANCELLED) {
                foreach ($this->items as $item) {
                    Product::whereKey($item->product_id)->increment('quantity', $item->quantity);
                }
                if ($this->promotion_id) {
                    Promotion::whereKey($this->promotion_id)->where('used_count', '>', 0)->decrement('used_count');
                }
            }

            $data = ['status' => $status];
            if ($status === self::COMPLETED) {
                $data['payment_status'] = 1; // giao thành công -> đã thu tiền (COD)
            }
            $this->update($data);

            $this->histories()->create(['status' => $status, 'note' => $note, 'changed_by' => $adminId]);
        });
    }
}
