<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Cart extends Model
{
    protected $fillable = ['member_id', 'session_id'];
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    /** Tổng số lượng sản phẩm (hiển thị trên biểu tượng giỏ hàng) */
    public function totalQuantity(): int
    {
        return (int) $this->items->sum('quantity');
    }

    /** Tổng tiền theo GIÁ HIỆN TẠI của sản phẩm (cần load items.product trước) */
    public function totalAmount(): float
    {
        return (float) $this->items->sum(fn (CartItem $item) => $item->product->finalPrice() * $item->quantity);
    }

    /**
     * Gộp giỏ của khách (session_id) vào giỏ của thành viên khi đăng nhập.
     * Sản phẩm trùng thì cộng số lượng, nhưng không vượt quá tồn kho.
     */
    public static function mergeGuestCart(string $sessionId, Member $member): void
    {
        $guestCart = static::with('items.product')
            ->where('session_id', $sessionId)
            ->whereNull('member_id')
            ->first();

        if (! $guestCart) {
            return;
        }

        DB::transaction(function () use ($guestCart, $member) {
            $memberCart = static::firstOrCreate(['member_id' => $member->id]);

            foreach ($guestCart->items as $guestItem) {
                $existing = $memberCart->items()->where('product_id', $guestItem->product_id)->first();
                $newQty   = min(($existing?->quantity ?? 0) + $guestItem->quantity, $guestItem->product->quantity);

                if ($newQty <= 0) {
                    continue; // sản phẩm đã hết hàng -> bỏ qua
                }

                $memberCart->items()->updateOrCreate(
                    ['product_id' => $guestItem->product_id],
                    ['quantity' => $newQty, 'price' => $guestItem->product->finalPrice()]
                );
            }

            $guestCart->delete(); // cart_items của giỏ khách tự xóa (ON DELETE CASCADE)
        });
    }
}