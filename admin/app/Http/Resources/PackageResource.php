<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PackageResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'tagline' => $this->tagline,
            'accent' => $this->accent,
            'bg' => $this->bg,
            'featured' => $this->featured,
            'prices' => $this->pricesArray(),
            'sort_order' => $this->sort_order,
            'is_active' => $this->is_active,
            'features' => PackageFeatureResource::collection($this->features),
        ];
    }
}
