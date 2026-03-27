<?php

namespace Tests\Feature\API\Product;

use App\Models\Category;
use App\Models\Color;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductReview;
use App\Models\Tag;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Tests\Feature\API\TestCase as ApiTestCase;

class TestCase extends ApiTestCase
{
    protected const INDEX_URI = '/api/products';
    protected const SHOW_URI_TEMPLATE = '/api/products/{sku}';
    protected const FILTER_LIST_URI = '/api/products/filters';
    protected const TABS_URI = '/api/products/tabs';
    protected const SORT_LIST_URI = '/api/products/sorts';
    protected const KEYS_CACHE_KEY = 'product:keys';
    protected const INDEX_CACHE_KEY_TEMPLATE = 'product:index:{data}';
    protected const SHOW_BY_ID_CACHE_KEY_TEMPLATE = 'product:show_by_id:{id}';
    protected const SHOW_BY_SKU_CACHE_KEY_TEMPLATE = 'product:show_by_sku:{sku}';
    protected const TAGS_CACHE_KEY_TEMPLATE = 'product:tags:{id}';
    protected const COLORS_CACHE_KEY_TEMPLATE = 'product:colors:{id}';
    protected const PRICES_CACHE_KEY = 'product:prices';
    protected const TAB_CACHE_KEY_TEMPLATE = 'product:tab:{data}';
    protected const CATEGORY_INDEX_CACHE_KEY = 'category:index';
    protected const CATEGORY_SHOW_BY_ID_CACHE_KEY_TEMPLATE = 'category:show_by_id:{id}';
    protected const CATEGORY_PRODUCTS_CACHE_KEY_TEMPLATE = 'category:products:{id}';
    protected const CATEGORY_CHILDREN_CACHE_KEY_TEMPLATE = 'category:children:{id}';
    protected const TAG_INDEX_CACHE_KEY = 'tag:index';
    protected const COLOR_INDEX_CACHE_KEY = 'color:index';

    protected function getIndexUri(): string
    {
        return self::INDEX_URI;
    }

    protected function getShowUri(string $sku): string
    {
        return str_replace('{sku}', $sku, self::SHOW_URI_TEMPLATE);
    }

    protected function getFilterListUri(): string
    {
        return self::FILTER_LIST_URI;
    }

    protected function getTabsUri(): string
    {
        return self::TABS_URI;
    }

    protected function getSortListUri(): string
    {
        return self::SORT_LIST_URI;
    }

    protected function getKeysCacheKey(): string
    {
        return self::KEYS_CACHE_KEY;
    }

    protected function getIndexCacheKey(array $data): string
    {
        return str_replace('{data}', md5(json_encode($data)), self::INDEX_CACHE_KEY_TEMPLATE);
    }

    protected function getShowByIdCacheKey(int $id): string
    {
        return str_replace('{id}', $id, self::SHOW_BY_ID_CACHE_KEY_TEMPLATE);
    }

    protected function getShowBySkuCacheKey(string $sku): string
    {
        return str_replace('{sku}', $sku, self::SHOW_BY_SKU_CACHE_KEY_TEMPLATE);
    }

    protected function getTagsCacheKey(int $id): string
    {
        return str_replace('{id}', $id, self::TAGS_CACHE_KEY_TEMPLATE);
    }

    protected function getColorsCacheKey(int $id): string
    {
        return str_replace('{id}', $id, self::COLORS_CACHE_KEY_TEMPLATE);
    }

    protected function getPricesCacheKey(): string
    {
        return self::PRICES_CACHE_KEY;
    }

    protected function getTabCacheKey(array $data): string
    {
        return str_replace('{data}', md5(json_encode($data)), self::TAB_CACHE_KEY_TEMPLATE);
    }

    protected function getCategoryIndexCacheKey(): string
    {
        return self::CATEGORY_INDEX_CACHE_KEY;
    }

    protected function getCategoryShowByIdCacheKey(int $id): string
    {
        return str_replace('{id}', $id, self::CATEGORY_SHOW_BY_ID_CACHE_KEY_TEMPLATE);
    }

    protected function getCategoryProductsCacheKey(int $id): string
    {
        return str_replace('{id}', $id, self::CATEGORY_PRODUCTS_CACHE_KEY_TEMPLATE);
    }

    protected function getCategoryChildrenCacheKey(int $id): string
    {
        return str_replace('{id}', $id, self::CATEGORY_CHILDREN_CACHE_KEY_TEMPLATE);
    }

    protected function getTagIndexCacheKey(): string
    {
        return self::TAG_INDEX_CACHE_KEY;
    }

    protected function getColorIndexCacheKey(): string
    {
        return self::COLOR_INDEX_CACHE_KEY;
    }

    protected function makeJsonIndexProducts(LengthAwarePaginator|Collection $products): array
    {
        return $products->map(fn (Product $product) => $this->makeJsonIndexProduct($product))->toArray();
    }

    protected function makeJsonIndexProduct(?Product $product): ?array
    {
        return $product ? array_merge($this->makeJsonProduct($product), [
            'category'        => $this->makeJsonCategory($product->getCategory()),
            'count_reviews'   => count($product->getActiveProductReviews()),
            'average_rating'  => $product->getAverageRating(),
        ]) : null;
    }

    protected function makeJsonShowProduct(?Product $product): ?array
    {
        if (empty($product)) {
            return null;
        }
        $group = $product->getGroup();
        $activeProductReviews = $product->getActiveProductReviews();
        return array_merge($this->makeJsonProduct($product), [
            'category'        => $this->makeJsonCategory($product->getCategory()),
            'product_images'  => $this->makeJsonProductImages($product->getProductImages()),
            'group_products'  => $group ? $this->makeJsonProductGroups($group->getActiveProducts()) : [],
            'tags'            => $this->makeJsonTags($product->getTags()),
            'reviews'         => $this->makeJsonProductReviews($activeProductReviews),
            'count_reviews'   => count($activeProductReviews),
            'average_rating'  => $product->getAverageRating(),
        ]);
    }

    protected function makeJsonProductImages(Collection $productImages): array
    {
        return $productImages->map(
            fn (ProductImage $productImage) => $this->makeJsonProductImage($productImage)
        )->toArray();
    }

    protected function makeJsonProductImage(?ProductImage $productImage): ?array
    {
        return $productImage ? [
            'id'         => $productImage->id,
            'product_id' => $productImage->product_id,
            'url'        => $productImage->imageUrl,
        ] : null;
    }

    protected function makeJsonProductGroups(Collection $product): array
    {
        return $product->map(
            fn (Product $product) => $this->makeJsonProductGroup($product)
        )->toArray();
    }

    protected function makeJsonProductGroup(?Product $product): ?array
    {
        return $product ? [
            'id'     => $product->id,
            'sku'    => $product->sku,
            'colors' => $this->makeJsonColors($product->getColors()),
        ] : null;
    }

    protected function makeJsonTags(Collection $tags): array
    {
        return $tags->map(fn (Tag $tag) => $this->makeJsonTag($tag))->toArray();
    }

    protected function makeJsonTag(?Tag $tag): ?array
    {
        return $tag ? [
            'id'    => $tag->id,
            'title' => $tag->title,
        ] : null;
    }

    protected function makeJsonColors(Collection $colors): array
    {
        return $colors->map(fn (Color $color) => $this->makeJsonColor($color))->toArray();
    }

    protected function makeJsonColor(?Color $color): ?array
    {
        return $color ? [
            'id'        => $color->id,
            'title'     => $color->title,
            'rgb_value' => $color->rgb_value,
        ] : null;
    }

    protected function makeJsonProductReviews(Collection $productReviews): array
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

    protected function makeJsonCategories(Collection $categories): array
    {
        return $categories->map(fn (Category $category) => $this->makeJsonCategory($category))->toArray();
    }
}
