<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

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
            'src' => $this->video_file ? Storage::disk('public')->url($this->video_file) : $this->src,
            'type' => $this->video_file ? 'self' : $this->type,
            'video_file' => $this->video_file,
            'cover' => $this->cover,
            'sort_order' => $this->sort_order,
            'is_active' => $this->is_active,
        ];
    }
}
