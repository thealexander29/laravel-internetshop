<?php

namespace App\Http\Resources\Category;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TreeCategoryResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var Category $this */
        return [
            'id'        => $this->id,
            'title'     => $this->title,
            'code'      => $this->code,
            'image_url' => $this->imageUrl,
            'parent'    => new CategoryResource($this->parent),
            'children'  => ChildrenCategoryResource::collection($this->children),
        ];
    }
}
