<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Brand;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use App\Http\Resources\BrandResource;

class BrandController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $brands = Brand::active()
            ->orderBy('sort_order')
            ->paginate(2);

        return BrandResource::collection($brands);
    }
    public function show($id): BrandResource
    {
        $brand = Brand::active()
            ->findOrFail($id);

        return new BrandResource($brand);
    }
     public function slug($slug): BrandResource
    {
        $brand = Brand::active()
            ->where('slug', $slug)
            ->firstOrFail(); 
        
        return new BrandResource($brand);
    }
}