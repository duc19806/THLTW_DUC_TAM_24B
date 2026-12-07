<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BrandResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,
            'name'       => $this->name,
            'slug'       => $this->slug,
            'sort_order' => $this->sort_order,
            'status'     => $this->status,
            'deleted_at' => $this->deleted_at?->format('Y-m-d H:i:s'),
        ];
    }
    
}
