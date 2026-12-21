<?php

namespace App\Http\Resources;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                   => $this->id,
            'order_code'           => $this->order_code,
            'status'               => $this->order_status,
            'status_label'         => $this->statusLabel(),
            'can_cancel'           => $this->order_status === Order::PENDING,
            'payment_method'       => $this->payment_method,
            'payment_method_label' => Order::PAYMENT_METHODS[$this->payment_method] ?? $this->payment_method,
            'payment_status'       => $this->payment_status,
            'payment_status_label' => $this->payment_status === 'paid' ? 'Đã thanh toán' : 'Chưa thanh toán',
            'receiver'             => [
                'name'    => $this->shipping_recipient,
                'phone'   => $this->shipping_phone,
                'address' => $this->shipping_address,
            ],
            'note'                 => $this->note,
            'subtotal'             => (float) $this->subtotal,
            'discount'             => (float) $this->discount_amount,
            'shipping_fee'         => (float) $this->shipping_fee,
            'total'                => (float) $this->total_amount,
            'promotion_code'       => $this->promo_code,
            'items_count'          => $this->whenCounted('items'),
            'items'                => $this->whenLoaded('items', fn () => $this->items->map(fn ($item) => [
                'id'           => $item->id,
                'variant_id'   => $item->variant_id,
                'product_name' => $item->product_name_snapshot,  // tên lúc mua
                'variant_name' => $item->variant_name_snapshot,
                'price'        => (float) $item->unit_price,     // giá lúc mua
                'quantity'     => $item->quantity,
                'subtotal'     => (float) ($item->unit_price * $item->quantity),
            ])),
            'histories'            => $this->status_history ?? [],
            'created_at'           => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}