<?php

namespace App\Http\Resources\Page;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PageResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'                   => $this->id,
            'title'                => $this->title,
            'code'                 => $this->code,
            'background_image_url' => $this->backgroundImageUrl,
            'parent'               => new PageResource($this->parent),
            'content'              => $this->content,
        ];
    }
}
