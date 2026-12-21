<?php

namespace App\Http\Resources;

use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class CartResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'    => $this->id,
            'items' => $this->items->map(function (CartItem $item) {
                $product = $item->product;
                $price   = $product->finalPrice();

                return [
                    'id'            => $item->id,
                    'product_id'    => $product->id,
                    'name'          => $product->name,
                    'slug'          => $product->slug,
                    'thumbnail_url' => $product->thumbnail ? Storage::disk('public')->url($product->thumbnail) : null,
                    'price'         => $price,
                    'quantity'      => $item->quantity,
                    'stock'         => $product->quantity,
                    // false khi sản phẩm bị ẩn hoặc không đủ hàng -> frontend hiện cảnh báo
                    'available'     => $product->status === 'active' && $item->quantity <= $product->quantity,
                    'subtotal'      => $price * $item->quantity,
                ];
            })->values(),
            'total_quantity' => $this->totalQuantity(),
            'total_amount'   => $this->totalAmount(),
        ];
    }
}
