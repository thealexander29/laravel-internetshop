<?php

namespace App\Http\Resources\Category;

use Illuminate\Http\Request;

class ChildrenCategoryResource extends CategoryResource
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
            'image_url'            => $this->imageUrl,
            'background_image_url' => $this->backgroundImageUrl,
            'active'               => $this->active,
            'children'             => self::collection($this->children),
        ];
    }
}
