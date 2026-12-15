<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Cart;
use App\Models\Member;
use Illuminate\Http\Request;

trait ResolvesCart
{
    /**
     * Tìm giỏ hàng của người đang gọi API.
     * - Thành viên: header Authorization: Bearer <token>
     * - Khách:      header X-Cart-Session: <chuỗi do frontend tạo>
     * $create = true: chưa có giỏ thì tạo mới.
     */
    protected function findCart(Request $request, bool $create = false): ?Cart
    {
        // Route giỏ hàng không gắn auth:sanctum, nên tự đọc token qua guard 'sanctum'
        $member = auth('sanctum')->user();

        if ($member instanceof Member) {
            $conditions = ['member_id' => $member->id];
        } else {
            $sessionId = $request->header('X-Cart-Session');

            if (! $sessionId || strlen($sessionId) > 100) {
                abort(response()->json([
                    'message' => 'Khách chưa đăng nhập cần gửi header X-Cart-Session.',
                ], 400));
            }

            $conditions = ['member_id' => null, 'session_id' => $sessionId];
        }

        return $create ? Cart::firstOrCreate($conditions) : Cart::where($conditions)->first();
    }
}
