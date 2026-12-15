<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    // POST /api/orders — Đặt hàng (tính tiền, trừ tồn kho trong 1 DB::transaction)
    public function store(CheckoutRequest $request): JsonResponse
    {
        $authUser = auth('sanctum')->user();

        $order = DB::transaction(function () use ($request, $authUser) {
            // 1. Gom số lượng theo variant_id và khóa các dòng tồn kho (lockForUpdate)
            $requestedQty = [];
            foreach ($request->input('items') as $item) {
                $variantId = (int) $item['variant_id'];
                $requestedQty[$variantId] = ($requestedQty[$variantId] ?? 0) + (int) $item['quantity'];
            }

            $variants = DB::table('product_variants')
                ->join('products', 'product_variants.product_id', '=', 'products.id')
                ->whereIn('product_variants.id', array_keys($requestedQty))
                ->select(
                    'product_variants.id',
                    'product_variants.variant_name',
                    'product_variants.original_price',
                    'product_variants.sale_price',
                    'product_variants.stock_quantity',
                    'products.name as product_name',
                    'products.price as product_price',
                    'products.status as product_status',
                    'products.deleted_at as product_deleted_at',
                )
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // 2 + 3. Kiểm tra sản phẩm còn bán, đủ tồn kho và tính tạm tính
            $subtotal = 0.0;
            $lines = [];

            foreach ($requestedQty as $variantId => $qty) {
                $variant = $variants->get($variantId);

                if (! $variant || $variant->product_status !== 'active' || $variant->product_deleted_at !== null) {
                    throw ValidationException::withMessages([
                        'items' => 'Có sản phẩm đã ngừng bán, vui lòng kiểm tra lại.',
                    ]);
                }

                if ($qty > (int) $variant->stock_quantity) {
                    throw ValidationException::withMessages([
                        'items' => "Sản phẩm \"{$variant->variant_name}\" chỉ còn {$variant->stock_quantity} trong kho.",
                    ]);
                }

                $unitPrice = (float) ($variant->sale_price ?? $variant->original_price);
                if ($unitPrice <= 0) {
                    $unitPrice = (float) $variant->product_price;
                }

                $subtotal += $unitPrice * $qty;
                $lines[] = [
                    'variant'    => $variant,
                    'unit_price' => $unitPrice,
                    'quantity'   => $qty,
                ];
            }

            // 4. Kiểm tra mã khuyến mãi (nếu có gửi)
            $promoCode = null;
            $discount = 0.0;

            if ($request->filled('promo_code')) {
                $code = strtoupper(trim((string) $request->input('promo_code')));
                $promotion = DB::table('promotions')->where('code', $code)->first();

                if (! $promotion || $promotion->status !== 'active') {
                    throw ValidationException::withMessages([
                        'promo_code' => 'Mã khuyến mãi không tồn tại hoặc đã ngừng hoạt động.',
                    ]);
                }

                $now = now();
                if ($now->lt($promotion->start_date) || $now->gt($promotion->end_date)) {
                    throw ValidationException::withMessages([
                        'promo_code' => 'Mã khuyến mãi đã hết hạn hoặc chưa đến thời gian áp dụng.',
                    ]);
                }

                if ($subtotal < (float) $promotion->min_order_amount) {
                    throw ValidationException::withMessages([
                        'promo_code' => 'Đơn hàng chưa đạt giá trị tối thiểu để dùng mã này.',
                    ]);
                }

                $discount = $promotion->discount_type === 'percent'
                    ? round($subtotal * ((float) $promotion->discount_value / 100), 2)
                    : (float) $promotion->discount_value;

                $discount = min($discount, $subtotal);
                $promoCode = $promotion->code;
            }

            // 5. Tính phí vận chuyển & tổng tiền
            $shippingFee = Order::shippingFeeFor($subtotal);
            $totalAmount = max(0.0, $subtotal - $discount + $shippingFee);

            // 6a. Tạo đơn hàng mới với trạng thái ban đầu: Chưa xác nhận (pending)
            $order = Order::create([
                'order_code'         => Order::generateCode(),
                'user_id'            => $authUser instanceof User ? $authUser->id : null,
                'shipping_recipient' => $request->input('shipping_recipient'),
                'shipping_phone'     => $request->input('shipping_phone'),
                'shipping_address'   => $request->input('shipping_address'),
                'promo_code'         => $promoCode,
                'subtotal'           => $subtotal,
                'shipping_fee'       => $shippingFee,
                'discount_amount'    => $discount,
                'total_amount'       => $totalAmount,
                'payment_method'     => $request->input('payment_method'),
                'payment_status'     => 'unpaid',
                'order_status'       => Order::PENDING,
                'note'               => $request->input('note'),
                'status_history'     => [[
                    'status'       => Order::PENDING,
                    'status_label' => Order::STATUS_LABELS[Order::PENDING],
                    'note'         => 'Khách đặt hàng',
                    'changed_by'   => null,
                    'created_at'   => now()->format('Y-m-d H:i:s'),
                ]],
            ]);

            // 6b. Tạo chi tiết đơn hàng (order_items) & trừ tồn kho
            foreach ($lines as $line) {
                $order->items()->create([
                    'variant_id'            => $line['variant']->id,
                    'product_name_snapshot' => $line['variant']->product_name,
                    'variant_name_snapshot' => $line['variant']->variant_name,
                    'unit_price'            => $line['unit_price'],
                    'quantity'              => $line['quantity'],
                ]);

                DB::table('product_variants')
                    ->where('id', $line['variant']->id)
                    ->decrement('stock_quantity', $line['quantity']);
            }

            return $order;
        });

        return (new OrderResource($order->load('items')))
            ->additional(['message' => 'Đặt hàng thành công.'])
            ->response()
            ->setStatusCode(201);
    }

    // GET /api/orders/lookup?order_code=DH2612150001&phone=0901234567 — Khách tra cứu đơn
    public function lookup(Request $request): OrderResource
    {
        $data = $request->validate([
            'order_code' => ['required', 'string', 'max:50'],
            'phone'      => ['required', 'string', 'max:20'],
        ]);

        $order = Order::with('items')
            ->where('order_code', $data['order_code'])
            ->where('shipping_phone', $data['phone'])
            ->firstOrFail();

        return new OrderResource($order);
    }
}
