<?php

namespace App\Http\Resources\Wishlist;

use App\Services\Wishlist\WishlistService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class WishlistResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        /** @var WishlistService $this */
        return [
            'wishlist' => WishlistItemResource::collection($this->getWishlist()),
        ];
    }
}
