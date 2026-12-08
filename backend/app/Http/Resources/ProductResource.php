<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'category_id'     => $this->category_id,
            'brand_id'        => $this->brand_id,
            'name'            => $this->name,
            'slug'            => $this->slug,
            'description'     => $this->description,
            'specs'           => $this->specs,
            'warranty_months' => $this->warranty_months,
            'price'           => $this->price,
            'status'          => $this->status,
            'created_at'      => $this->created_at,
            'updated_at'      => $this->updated_at,
            'deleted_at'      => $this->deleted_at?->format('Y-m-d H:i:s'),
            'category'        => new CategoryResource($this->whenLoaded('category')),
            'brand'           => new BrandResource($this->whenLoaded('brand')),
        ];
    }

}
