<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\BrandRequest;
use App\Http\Resources\BrandResource;
use App\Models\Brand;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class BrandController extends Controller
{
    // GET /api/admin/brands?page=&per_page=&keyword=&status=&all=1
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Brand::query()
            ->when($request->filled('keyword'), fn ($q) =>
                $q->where('name', 'like', '%' . $request->input('keyword') . '%'))
            ->when($request->filled('status'), fn ($q) =>
                $q->where('status', $request->input('status')))
            ->orderByDesc('id');

        // ?all=1 -> trả toàn bộ (dùng cho ô chọn thương hiệu)
        if ($request->boolean('all')) {
            return BrandResource::collection($query->get());
        }

        // Giới hạn per_page trong khoảng 1..50
        $perPage = max(1, min($request->integer('per_page', 10), 50));
        $brands = $query->paginate($perPage)->withQueryString();

        return BrandResource::collection($brands);
    }

    // GET /api/admin/brands/{brand}
    public function show(Brand $brand): BrandResource
    {
        return new BrandResource($brand);
    }

    // POST /api/admin/brands
    public function store(BrandRequest $request): JsonResponse
    {
        $brand = Brand::create($request->validated());

        return (new BrandResource($brand->refresh()))
            ->additional(['message' => 'Thêm thương hiệu thành công.'])
            ->response()
            ->setStatusCode(201);
    }

    // PUT /api/admin/brands/{brand}
    public function update(BrandRequest $request, Brand $brand): BrandResource
    {
        $brand->update($request->validated());

        return (new BrandResource($brand))
            ->additional(['message' => 'Cập nhật thương hiệu thành công.']);
    }
//duc
    // GET /api/admin/brands/trash
    public function trash(Request $request): AnonymousResourceCollection
    {
        $perPage = $request->input('per_page', 10);
        $brands = Brand::onlyTrashed()
            ->orderByDesc('deleted_at')
            ->paginate(5);

        return BrandResource::collection($brands);
    }

    // DELETE /api/admin/brands/{brand} (xóa mềm)
    public function destroy(Brand $brand): JsonResponse
    {
        // Không xóa thương hiệu còn sản phẩm chưa bị xóa mềm
        if (DB::table('products')->where('brand_id', $brand->id)->whereNull('deleted_at')->exists()) {
            return response()->json([
                'message' => 'Không thể xóa: thương hiệu đang chứa sản phẩm.',
            ], 422);
        }

        $brand->delete();

        return response()->json([
            'message'    => 'Đã xóa mềm thương hiệu.',
            'deleted_at' => $brand->deleted_at?->format('Y-m-d H:i:s'),
        ]);
    }

    // PATCH /api/admin/brands/{id}/restore (khôi phục từ thùng rác)
    public function restore(int $id): BrandResource
    {
        // onlyTrashed(): chỉ tìm thương hiệu đang nằm trong thùng rác (deleted_at khác NULL)
        $brand = Brand::onlyTrashed()->findOrFail($id);

        // restore(): đưa deleted_at về NULL để hiện lại ở danh sách chính
        $brand->restore();

        return (new BrandResource($brand))
            ->additional(['message' => 'Khôi phục thương hiệu thành công.']);
    }
}
//
