<?php

namespace App\Http\Resources\Category;

use Illuminate\Http\Request;

class TreeCategoryResource extends CategoryResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'parent'   => new CategoryResource($this->getParent()),
            'children' => ChildrenCategoryResource::collection($this->getActiveChildren()),
        ]);
    }
}
