<?php

namespace Tests\Feature\API\ProductReview;

use App\Models\ProductReview;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Tests\Feature\API\TestCase as ApiTestCase;

class TestCase extends ApiTestCase
{
    protected const DATABASE = 'product_reviews';
    protected const INDEX_URI = '/api/product_reviews';
    protected const SHOW_URI = '/api/product_reviews';
    protected const SHOW_URI_TEMPLATE = '/api/products/{product_id}/review';
    protected const STORE_URI = '/api/product_reviews';
    protected const INDEX_CACHE_KEY = 'product_review:index';
    protected const SHOW_CACHE_KEY_TEMPLATE = 'product_review:show:{product_id}:{user_id}';
    protected const PRODUCT_CACHE_KEY_TEMPLATE = 'product_review:product:{product_id}:{user_id}';
    protected const PRODUCT_REVIEWS_CACHE_KEY_TEMPLATE = 'product:reviews:{id}';

    protected function getIndexUri(): string
    {
        return self::INDEX_URI;
    }

    protected function getShowUri(int|string $productId): string
    {
        return str_replace('{product_id}', $productId, self::SHOW_URI_TEMPLATE);
    }

    protected function getStoreUri(): string
    {
        return self::STORE_URI;
    }

    protected function getIndexCacheKey(): string
    {
        return self::INDEX_CACHE_KEY;
    }

    protected function getShowCacheKey(int $productId, int $userId): string
    {
        return str_replace(['{product_id}', '{user_id}'], [$productId, $userId], self::SHOW_CACHE_KEY_TEMPLATE);
    }

    protected function getProductCacheKey(int $productId, int $userId): string
    {
        return str_replace(['{product_id}', '{user_id}'], [$productId, $userId], self::PRODUCT_CACHE_KEY_TEMPLATE);
    }

    protected function getProductReviewsCacheKey(int $id): string
    {
        return str_replace('{id}', $id, self::PRODUCT_REVIEWS_CACHE_KEY_TEMPLATE);
    }

    protected function makeJsonProductReviews(LengthAwarePaginator|Collection $productReviews): array
    {
        return $productReviews->map(
            fn (ProductReview $productReview) => $this->makeJsonProductReview($productReview)
        )->toArray();
    }

    protected function makeJsonProductReview(?ProductReview $productReview): ?array
    {
        return $productReview ? [
            'id'         => $productReview->id,
            'product_id' => $productReview->product_id,
            'product'    => $this->makeJsonIndexProduct($productReview->getProduct()),
            'user_name'  => $productReview->user_name,
            'rating'     => $productReview->rating,
            'title'      => $productReview->title,
            'review'     => $productReview->review,
            'date_added' => date('d.m.Y', strtotime($productReview->created_at)),
        ] : null;
    }
}
