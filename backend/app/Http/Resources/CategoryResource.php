<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CategoryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'parent_id'  => $this->parent_id,
            'name'       => $this->name,
            'slug'       => $this->slug,
            'sort_order'  => $this->sort_order,
            'is_featured' => $this->is_featured,
            'status'      => $this->status,
            'deleted_at'  => $this->deleted_at?->format('Y-m-d H:i:s'),
            'parent'     => new CategoryResource($this->whenLoaded('parent')),
            'children'   => CategoryResource::collection(
                              $this->whenLoaded('children')),
        ];
    }
}