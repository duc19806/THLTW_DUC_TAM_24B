<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Concerns\ResolvesCart;
use App\Http\Controllers\Controller;
use App\Http\Requests\CartItemRequest;
use App\Http\Resources\CartResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    use ResolvesCart; // có hàm findCart()

    /** GET /api/cart - Xem giỏ hàng */
    public function index(Request $request): CartResource|JsonResponse
    {
        $cart = $this->findCart($request);

        if (! $cart) { // chưa từng thêm gì -> trả giỏ rỗng, không tạo bản ghi thừa
            return response()->json(['data' => [
                'id' => null, 'items' => [], 'total_quantity' => 0, 'total_amount' => 0,
            ]]);
        }

        return new CartResource($cart->load('items.product'));
    }

    /** POST /api/cart/items - Thêm sản phẩm (đã có trong giỏ thì cộng dồn) */
    public function store(CartItemRequest $request): JsonResponse
    {
        $product = Product::active()->find($request->integer('product_id'));

        if (! $product) {
            return response()->json(['message' => 'Sản phẩm không tồn tại hoặc đã ngừng bán.'], 404);
        }

        $cart   = $this->findCart($request, create: true);
        $item   = $cart->items()->where('product_id', $product->id)->first();
        $newQty = ($item?->quantity ?? 0) + $request->integer('quantity');

        if ($newQty > $product->quantity) {
            return $this->outOfStock($product);
        }

        $cart->items()->updateOrCreate(
            ['product_id' => $product->id],
            ['quantity' => $newQty, 'price' => $product->finalPrice()],
        );

        return (new CartResource($cart->load('items.product')))->response()->setStatusCode(201);
    }

    /** PUT /api/cart/items/{itemId} - Cập nhật số lượng */
    public function update(CartItemRequest $request, int $itemId): CartResource|JsonResponse
    {
        $cart = $this->findCart($request);
        abort_if(! $cart, 404, 'Giỏ hàng trống.');

        // Chỉ tìm trong giỏ của chính người gọi -> đoán id của người khác cũng không sửa được
        $item = $cart->items()->with('product')->findOrFail($itemId);

        if ($request->integer('quantity') > $item->product->quantity) {
            return $this->outOfStock($item->product);
        }

        $item->update(['quantity' => $request->integer('quantity')]);

        return new CartResource($cart->load('items.product'));
    }

    /** DELETE /api/cart/items/{itemId} - Xóa 1 dòng */
    public function destroy(Request $request, int $itemId): CartResource
    {
        $cart = $this->findCart($request);
        abort_if(! $cart, 404, 'Giỏ hàng trống.');

        $cart->items()->findOrFail($itemId)->delete();

        return new CartResource($cart->load('items.product'));
    }

    /** DELETE /api/cart - Xóa toàn bộ giỏ */
    public function clear(Request $request): JsonResponse
    {
        $this->findCart($request)?->items()->delete();

        return response()->json(['message' => 'Đã xóa toàn bộ giỏ hàng.']);
    }

    private function outOfStock(Product $product): JsonResponse
    {
        return response()->json([
            'message' => "Sản phẩm \"{$product->name}\" chỉ còn {$product->quantity} trong kho.",
            'errors'  => ['quantity' => ["Số lượng tối đa có thể mua là {$product->quantity}."]],
        ], 422);
    }
}
