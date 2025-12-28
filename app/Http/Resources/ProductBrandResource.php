<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class ProductBrandResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => (int) $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'code' => $this->code,
            'supplier_id' => (int) $this->supplier_id,
            'sequence' => $this->sequence ? (float) $this->sequence : 0.0,
            'image' => $this->image ? asset(\Illuminate\Support\Facades\Storage::url($this->image)) : null,
            'image_name' => $this->image ? basename($this->image) : null,
            'release_date' => $this->release_date?->format('Y-m-d'),
            'release_time' => $this->release_time?->format('H:i:s'),
            'is_active' => (bool) $this->is_active,
        ];
    }
}
