<?php

namespace App\Services\Product;

use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Pagination\LengthAwarePaginator;

interface ProductReviewServiceInterface
{
    public function getReviews(): LengthAwarePaginator;

    public function storeProductReview(array $data): ProductReview|false;

    public function updateProductReview(array $data): ProductReview|false;

    public function deleteProductReview(): bool;

    public function storeOrUpdateUserReview(array $data): ProductReview|false;

    public function getUserReview(int $userId): ?ProductReview;

    public function getProductByReview(ProductReview $productReview): ?Product;
}
