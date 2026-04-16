<?php

namespace App\Http\Resources\Wishlist;

use App\Http\Resources\Product\ShowProductResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "WishlistItemResource",
    title: "Продукты в избранном",
    description: "Ресурс продуктов в избранном",
    properties: [
        new OA\Property(
            property: "product",
            description: "Продукт",
            ref: "#/components/schemas/ShowProductResource"
        ),
    ]
)]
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
