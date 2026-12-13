<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VideoResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'subtitle' => $this->subtitle,
            'src' => $this->src,
            'type' => $this->type,
            'cover' => $this->cover,
            'sort_order' => $this->sort_order,
            'is_active' => $this->is_active,
        ];
    }
}