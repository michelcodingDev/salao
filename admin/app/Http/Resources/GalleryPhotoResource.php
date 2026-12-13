<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GalleryPhotoResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'image' => $this->image,
            'label' => $this->label,
            'position_x' => $this->position_x,
            'position_y' => $this->position_y,
            'depth_z' => $this->depth_z,
            'rotation' => $this->rotation,
            'width' => $this->width,
            'mobile_x' => $this->mobile_x,
            'mobile_y' => $this->mobile_y,
            'color' => $this->color,
            'sort_order' => $this->sort_order,
            'is_active' => $this->is_active,
        ];
    }
}
