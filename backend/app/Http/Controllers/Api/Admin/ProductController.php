<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    // GET /api/admin/products?page=&per_page=&keyword=&category_id=&brand_id=&status=&all=1
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Product::with(['category', 'brand'])
            ->when($request->filled('keyword'), fn ($q) =>
                $q->where('name', 'like', '%' . $request->input('keyword') . '%'))
            ->when($request->filled('category_id'), fn ($q) =>
                $q->where('category_id', $request->integer('category_id')))
            ->when($request->filled('brand_id'), fn ($q) =>
                $q->where('brand_id', $request->integer('brand_id')))
            ->when($request->filled('status'), fn ($q) =>
                $q->where('status', $request->input('status')))
            ->orderByDesc('id');

        // ?all=1 -> trả toàn bộ
        if ($request->boolean('all')) {
            return ProductResource::collection($query->get());
        }

        // Giới hạn per_page trong khoảng 1..50
        $perPage = max(1, min($request->integer('per_page', 10), 50));
        $products = $query->paginate($perPage)->withQueryString();

        return ProductResource::collection($products);
    }

    // GET /api/admin/products/{product}
    public function show(Product $product): ProductResource
    {
        $product->load(['category', 'brand']);

        return new ProductResource($product);
    }

    // POST /api/admin/products
    public function store(ProductRequest $request): JsonResponse
    {
        $product = Product::create($request->validated());

        return (new ProductResource($product->refresh()->load(['category', 'brand'])))
            ->additional(['message' => 'Thêm sản phẩm thành công.'])
            ->response()
            ->setStatusCode(201);
    }

    // PUT /api/admin/products/{product}
    public function update(ProductRequest $request, Product $product): ProductResource
    {
        $product->update($request->validated());

        return (new ProductResource($product->load(['category', 'brand'])))
            ->additional(['message' => 'Cập nhật sản phẩm thành công.']);
    }
//duc
    // GET /api/admin/products/trash
    public function trash(Request $request): AnonymousResourceCollection
    {
        $perPage = $request->input('per_page', 10);
        $products = Product::onlyTrashed()
            ->with(['category', 'brand'])
            ->orderByDesc('deleted_at')
            ->paginate(5);

        return ProductResource::collection($products);
    }

    // DELETE /api/admin/products/{product} (xóa mềm)
    public function destroy(Product $product): JsonResponse
    {
        // Không xóa sản phẩm đã có trong đơn hàng
        $hasOrders = DB::table('order_items')
            ->join('product_variants', 'order_items.variant_id', '=', 'product_variants.id')
            ->where('product_variants.product_id', $product->id)
            ->exists();

        if ($hasOrders) {
            return response()->json([
                'message' => 'Không thể xóa: sản phẩm đã có trong đơn hàng.',
            ], 422);
        }

        $product->delete();

        return response()->json([
            'message'    => 'Đã xóa mềm sản phẩm.',
            'deleted_at' => $product->deleted_at?->format('Y-m-d H:i:s'),
        ]);
    }

    // PATCH /api/admin/products/{id}/restore (khôi phục từ thùng rác)
    public function restore(int $id): ProductResource
    {
        // onlyTrashed(): chỉ tìm sản phẩm đang nằm trong thùng rác (deleted_at khác NULL)
        $product = Product::onlyTrashed()->findOrFail($id);

        // restore(): đưa deleted_at về NULL để hiện lại ở danh sách chính
        $product->restore();

        return (new ProductResource($product->load(['category', 'brand'])))
            ->additional(['message' => 'Khôi phục sản phẩm thành công.']);
    }
}
//