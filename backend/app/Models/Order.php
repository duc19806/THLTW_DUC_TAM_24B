<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Order extends Model
{
    // 5 trạng thái đơn hàng khớp cột enum order_status trong MySQL
    public const PENDING   = 'pending';    // Chưa xác nhận
    public const CONFIRMED = 'confirmed';  // Đã xác nhận
    public const SHIPPING  = 'shipping';   // Đang giao
    public const COMPLETED = 'completed';  // Đã thanh toán / Hoàn tất
    public const CANCELLED = 'cancelled';  // Đã hủy

    public const STATUS_LABELS = [
        self::PENDING   => 'Chưa xác nhận',
        self::CONFIRMED => 'Đã xác nhận',
        self::SHIPPING  => 'Đang giao',
        self::COMPLETED => 'Đã thanh toán',
        self::CANCELLED => 'Đã hủy',
    ];

    public const PAYMENT_METHODS = [
        'COD'           => 'Thanh toán khi nhận hàng',
        'BANK_TRANSFER' => 'Chuyển khoản ngân hàng',
        'VNPAY'         => 'Thanh toán VNPay',
        'MOMO'          => 'Ví MoMo',
    ];

    public const PAYMENT_STATUS_LABELS = [
        'unpaid'   => 'Chưa thanh toán',
        'paid'     => 'Đã thanh toán',
        'refunded' => 'Đã hoàn tiền',
    ];

    // Quy tắc chuyển trạng thái hợp lệ (chỉ hủy được khi chưa xác nhận)
    public const NEXT_STATUSES = [
        self::PENDING   => [self::CONFIRMED, self::CANCELLED],
        self::CONFIRMED => [self::SHIPPING],
        self::SHIPPING  => [self::COMPLETED],
        self::COMPLETED => [],
        self::CANCELLED => [],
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
            'subtotal'        => 'decimal:2',
            'shipping_fee'    => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'total_amount'    => 'decimal:2',
            'status_history'  => 'array',
        ];
    }

    // 1 hóa đơn có nhiều chi tiết sản phẩm (order_items)
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'order_id');
    }

    // Trả về nhãn tiếng Việt của trạng thái hiện tại
    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->order_status] ?? $this->order_status;
    }

    // Sinh mã đơn hàng tự động theo ngày: DH2612150001
    public static function generateCode(): string
    {
        $prefix = 'DH' . now()->format('ymd');
        $lastCode = self::where('order_code', 'like', $prefix . '%')
            ->orderByDesc('order_code')
            ->value('order_code');

        $nextNumber = $lastCode ? ((int) substr($lastCode, -4)) + 1 : 1;

        return $prefix . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
    }

    // Tính phí vận chuyển: đơn từ 500.000đ miễn phí, dưới 500.000đ phí 30.000đ
    public static function shippingFeeFor(float $subtotal): float
    {
        return $subtotal >= 500000 ? 0.0 : 30000.0;
    }

    // Kiểm tra có được phép chuyển sang trạng thái mới không
    public function canTransitionTo(string $newStatus): bool
    {
        $allowed = self::NEXT_STATUSES[$this->order_status] ?? [];
        return in_array($newStatus, $allowed, true);
    }

    // Đổi trạng thái + lưu lịch sử + tự hoàn kho khi hủy + tự đánh dấu đã thanh toán khi hoàn tất
    public function changeStatus(string $newStatus, ?string $note = null, ?string $changedBy = null): void
    {
        DB::transaction(function () use ($newStatus, $note, $changedBy) {
            // Nếu hủy đơn -> hoàn lại số lượng tồn kho cho từng biến thể
            if ($newStatus === self::CANCELLED) {
                foreach ($this->items as $item) {
                    DB::table('product_variants')
                        ->where('id', $item->variant_id)
                        ->increment('stock_quantity', $item->quantity);
                }
            }

            // Ghi thêm 1 dòng vào mảng JSON status_history
            $history = $this->status_history ?? [];
            $history[] = [
                'status'       => $newStatus,
                'status_label' => self::STATUS_LABELS[$newStatus] ?? $newStatus,
                'note'         => $note,
                'changed_by'   => $changedBy,
                'created_at'   => now()->format('Y-m-d H:i:s'),
            ];

            $data = [
                'order_status'   => $newStatus,
                'status_history' => $history,
            ];

            // Khi chuyển sang Đã thanh toán / Hoàn tất -> cập nhật payment_status = 'paid'
            if ($newStatus === self::COMPLETED) {
                $data['payment_status'] = 'paid';
            }

            $this->update($data);
        });
    }
}