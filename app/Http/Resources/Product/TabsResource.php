<?php

namespace App\Http\Resources\Product;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TabsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            Product::TAB_NEW => IndexProductResource::collection($this[Product::TAB_NEW] ?? []),
            Product::TAB_HIT => IndexProductResource::collection($this[Product::TAB_HIT] ?? []),
            Product::TAB_SALE => IndexProductResource::collection($this[Product::TAB_SALE] ?? []),
        ];
    }
}
