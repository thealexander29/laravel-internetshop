<?php

namespace Tests\Feature\API\Wishlist;

use App\Models\Payment;
use App\Models\Product;
use App\Models\Shipping;
use App\Services\BaseService;
use Illuminate\Database\Eloquent\Collection;
use Tests\Feature\API\TestCase as ApiTestCase;

class TestCase extends ApiTestCase
{
    protected const INDEX_URI = '/api/wishlist';
    protected const PRODUCT_SHOW_BY_ID_CACHE_KEY_TEMPLATE = 'product:show_by_id:{id}';

    protected function getIndexUri(): string
    {
        return self::INDEX_URI;
    }

    protected function getProductShowByIdCacheKey(int $id): string
    {
        return str_replace('{id}', $id, self::PRODUCT_SHOW_BY_ID_CACHE_KEY_TEMPLATE);
    }

    protected function makeJsonWishlist(array $data): array
    {
        return [
            'wishlist' => $this->makeWishlist($data['wishlist']),
        ];
    }

    protected function makeWishlist(array $wishlistData): array
    {
        $wishlist = [];
        foreach ($wishlistData as $wishlistItem) {
            if (empty($wishlistItem['id'])) {
                continue;
            }
            $product = Product::find($wishlistItem['id']);
            if (empty($product)) {
                continue;
            }
            $wishlist[] = [
                'product' => $this->makeJsonShowProduct($product),
            ];
        }
        return $wishlist;
    }

    protected function makeJsonEmptyWishlist(): array
    {
        return [
            'wishlist' => [],
        ];
    }
}
