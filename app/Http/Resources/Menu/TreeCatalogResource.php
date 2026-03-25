<?php

namespace App\Http\Resources\Menu;

use Illuminate\Http\Request;

class TreeCatalogResource extends CatalogResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'parent'   => new CatalogResource($this->getParent()),
            'children' => ChildrenCatalogResource::collection($this->getActiveChildren()),
        ]);
    }
}
