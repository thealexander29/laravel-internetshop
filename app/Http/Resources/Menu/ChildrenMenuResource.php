<?php

namespace App\Http\Resources\Menu;

use Illuminate\Http\Request;

class ChildrenMenuResource extends MenuResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return array_merge(parent::toArray($request), [
            'children' => self::collection($this->getActiveChildren()),
        ]);
    }
}
