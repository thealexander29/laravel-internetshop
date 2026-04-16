<?php

namespace App\Http\Resources\Wishlist;

use App\Services\Wishlist\WishlistService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "WishlistResource",
    title: "Избранное",
    description: "Ресурс избранного",
    required: ["wishlist"],
    properties: [
        new OA\Property(
            property: "wishlist",
            description: "Продукты в избранном",
            type: "array",
            items: new OA\Items(ref: "#/components/schemas/WishlistItemResource")
        ),
    ]
)]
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
