<?php

namespace App\Http\Resources\Wishlist;

use App\Http\Resources\Product\ShowProductResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WishlistItemResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $result = [];
        if (isset($this['product'])) {
            $result['product'] = new ShowProductResource($this['product']);
        }
        return $result;
    }
}
