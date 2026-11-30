<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use App\Http\Resources\ProductResource;
use App\Http\Requests\StoreProductRequeRequest;


class ProductController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $products = Product::active()
            ->with(['category', 'brand'])
            ->orderBy('sort_order')
            ->paginate(2);

        return ProductResource::collection($products);
    }

    public function show($id): ProductResource
    {
        $product = Product::active()
            ->with(['category', 'brand'])
            ->findOrFail($id);

        return new ProductResource($product);
    }

    public function slug($slug): ProductResource
    {
        $product = Product::active()
            ->with(['category', 'brand'])
            ->where('slug', $slug)
            ->firstOrFail();

        return new ProductResource($product);
    }
}
