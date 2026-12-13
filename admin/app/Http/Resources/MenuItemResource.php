<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MenuItemResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'short_name' => $this->short_name,
            'category' => $this->category,
            'description' => $this->description,
            'tags' => $this->tags,
            'icon' => $this->icon,
            'accent' => $this->accent,
            'image' => $this->image,
            'packages' => $this->packages,
            'sort_order' => $this->sort_order,
            'is_active' => $this->is_active,
        ];
    }
}
