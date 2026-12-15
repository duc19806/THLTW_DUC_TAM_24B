<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    // 1. GET /api/admin/orders?status=&keyword=&per_page=10 — Xem danh sách hóa đơn
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Order::withCount('items')
            ->when($request->filled('status'), fn ($q) =>
                $q->where('order_status', $request->input('status')))
            ->when($request->filled('keyword'), function ($q) use ($request) {
                $kw = '%' . $request->input('keyword') . '%';
                $q->where(function ($sub) use ($kw) {
                    $sub->where('order_code', 'like', $kw)
                        ->orWhere('shipping_recipient', 'like', $kw)
                        ->orWhere('shipping_phone', 'like', $kw);
                });
            })
            ->latest('id');

        $perPage = max(1, min($request->integer('per_page', 10), 50));

        return OrderResource::collection($query->paginate($perPage)->withQueryString());
    }

    // 2. GET /api/admin/orders/{order} — Xem chi tiết hóa đơn (kèm order_items)
    public function show(Order $order): OrderResource
    {
        return new OrderResource($order->load('items'));
    }

    // 3. PATCH /api/admin/orders/{order}/status — Cập nhật trạng thái đơn hàng
    public function updateStatus(Request $request, Order $order): OrderResource|JsonResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in([
                Order::CONFIRMED,
                Order::SHIPPING,
                Order::COMPLETED,
            ])],
            'note'   => ['nullable', 'string', 'max:255'],
        ]);

        $newStatus = $data['status'];

        // Chặn nhảy cóc (vd: từ pending nhảy thẳng sang completed) hoặc đơn đã hủy
        if (! $order->canTransitionTo($newStatus)) {
            $newLabel = Order::STATUS_LABELS[$newStatus] ?? $newStatus;
            return response()->json([
                'message' => "Không thể chuyển đơn từ \"{$order->statusLabel()}\" sang \"{$newLabel}\".",
            ], 422);
        }

        $order->changeStatus($newStatus, $data['note'] ?? null, $request->user()?->full_name);

        return (new OrderResource($order->load('items')))
            ->additional(['message' => 'Đã cập nhật trạng thái đơn hàng.']);
    }

    // 4. PATCH /api/admin/orders/{order}/cancel — Hủy đơn (chỉ cho hủy khi chưa xác nhận)
    public function cancel(Request $request, Order $order): OrderResource|JsonResponse
    {
        $data = $request->validate([
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        // Chỉ được hủy khi đơn đang ở trạng thái "Chưa xác nhận" (pending)
        if ($order->order_status !== Order::PENDING) {
            return response()->json([
                'message' => 'Chỉ hủy được đơn hàng đang ở trạng thái "Chưa xác nhận".',
            ], 422);
        }

        $order->load('items');
        $reason = ! empty($data['note']) ? 'Hủy đơn: ' . $data['note'] : 'Hủy đơn hàng.';
        $order->changeStatus(Order::CANCELLED, $reason, $request->user()?->full_name);

        return (new OrderResource($order->refresh()->load('items')))
            ->additional(['message' => 'Đã hủy đơn hàng và hoàn lại tồn kho.']);
    }
}