<?php

namespace App\Services\Product;

use App\Models\Product;
use App\Models\ProductReview;
use App\Services\BaseService;
use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ProductReviewService extends BaseService implements ProductReviewServiceInterface
{
    const REDIS_KEY = 'product_reviews';
    private ?ProductReview $productReview = null;
    private ?Product $product = null;

    public function __construct(?ProductReview $productReview = null, Product $product = null)
    {
        if ($productReview) {
            $this->setProductReview($productReview);
        }
        if ($product) {
            $this->setProduct($product);
        }
    }

    private function getProductReview(): ?ProductReview
    {
        return $this->productReview;
    }

    private function setProductReview(ProductReview $productReview): void
    {
        $this->productReview = $productReview;
    }

    private function getProduct(): ?Product
    {
        return $this->product;
    }

    private function setProduct(Product $product): void
    {
        $this->product = $product;
    }

    private function getIndexCacheKey(): string
    {
        return self::REDIS_KEY . ":index";
    }

    private function getShowCacheKey(int $productId, int $userId): string
    {
        return self::REDIS_KEY . ":show:{$productId}:{$userId}";
    }

    private function getProductCacheKey(int $productId, int $userId): string
    {
        return self::REDIS_KEY . ":product:{$productId}:{$userId}";
    }

    protected function refreshIndex(): void
    {
        Cache::forget($this->getIndexCacheKey());
    }

    protected function refreshShow(ProductReview $productReview): void
    {
        $this->refreshShowByParams($productReview->product_id, $productReview->user_id);
    }

    private function refreshShowByParams(int $productId, int $userId): void
    {
        Cache::forget($this->getShowCacheKey($productId, $userId));
        Cache::forget($this->getProductCacheKey($productId, $userId));
    }

    protected function getIndexRelations(): array
    {
        return [
            ['service' => new ProductService()],
        ];
    }

    protected function getShowRelations(Model $model): array
    {
        return [
            ['service' => new ProductService(), 'model' => $model->product],
        ];
    }

    public function getReviews(): LengthAwarePaginator
    {
        return Cache::remember($this->getIndexCacheKey(), $this->getDefaultTtl(), function () {
            return $this->loadReviews();
        });
    }

    private function loadReviews(): LengthAwarePaginator
    {
        $page = $this->getDefaultPage();
        $pageSize = $this->getDefaultPageSize();
        return ProductReview::query()->orderBy('id', 'desc')->where([
            $this->getIsActiveCondition(),
        ])->paginate($pageSize, page: $page);
    }

    public function storeProductReview(array $data): ProductReview|false
    {
        try {
            DB::beginTransaction();
            $productReview = ProductReview::query()->create($this->prepareDataForStoreProductReview($data));
            if (empty($productReview)) {
                throw new Exception('Не удалось выполнить store');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $this->refreshIndex();
        $this->refreshShowByParams($productReview->product_id, $productReview->user_id);
        $relationsAfter = $this->getRelations($productReview);
        $this->refreshRelations($relationsAfter);
        return $productReview;
    }

    private function prepareDataForStoreProductReview(array $data): array
    {
        return array_merge($data, [
            'user_id' => auth()->user()->id,
        ]);
    }

    public function updateProductReview(array $data): ProductReview|false
    {
        $productReview = $this->getProductReview();
        $relationsBefore = $this->getRelations($productReview);
        $productId = $productReview->product_id;
        $userId = $productReview->user_id;
        try {
            DB::beginTransaction();
            if ($productReview->update($this->prepareDataForUpdateProductReview($data)) === false) {
                throw new Exception('Не удалось выполнить update');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $this->refreshIndex();
        $this->refreshShowByParams($productId, $userId);
        $this->refreshRelations($relationsBefore);
        $productReview = $productReview->fresh();
        $this->refreshShowByParams($productReview->product_id, $productReview->user_id);
        $relationsAfter = $this->getRelations($productReview);
        $this->refreshRelations($relationsAfter);
        return $productReview;
    }

    private function prepareDataForUpdateProductReview(array $data): array
    {
        if (empty($data['active'])) {
            $data['active'] = 0;
        }
        return $data;
    }

    public function deleteProductReview(): bool
    {
        $productReview = $this->getProductReview();
        $relationsBefore = $this->getRelations($productReview);
        $productIdBefore = $productReview->product_id;
        $userIdBefore = $productReview->user_id;
        try {
            DB::beginTransaction();
            if ($productReview->delete() === false) {
                throw new Exception('Не удалось выполнить delete');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $this->refreshIndex();
        $this->refreshShowByParams($productIdBefore, $userIdBefore);
        $this->refreshRelations($relationsBefore);
        return true;
    }

    public function storeOrUpdateUserReview(array $data): ProductReview|false
    {
        $productReview = $this->findUserReview($data);
        return $productReview ? $this->updateUserReview($data) : $this->storeUserReview($data);
    }

    private function findUserReview(array $data): ?ProductReview
    {
        $productReviewId = (int)($data['product_review_id'] ?? 0);
        $query = ProductReview::query();
        return $query->find($productReviewId) ?? $query->where([
            'product_id' => (int)$data['product_id'],
            'user_id'    => auth()->user()->id,
        ])->first();
    }

    private function storeUserReview(array $data): ProductReview|false
    {
        return $this->storeProductReview([
            'product_id' => $data['product_id'],
            'user_id'    => auth()->user()->id,
            'user_name'  => $data['user_name'],
            'rating'     => $data['rating'],
            'title'      => $data['title'],
            'review'     => $data['review'],
        ]);
    }

    private function updateUserReview(array $data): ProductReview|false
    {
        return $this->updateProductReview([
            'user_name' => $data['user_name'],
            'rating'    => $data['rating'],
            'title'     => $data['title'],
            'review'    => $data['review'],
            'active'    => 0,
        ]);
    }

    public function getUserReview(int $userId, ?int $productId = null): ?ProductReview
    {
        if ($productId === null) {
            $productId = $this->getProduct()->id;
        }
        $cacheKey = $this->getShowCacheKey($productId, $userId);
        return Cache::remember($cacheKey, $this->getDefaultTtl(), function () use ($userId) {
            return $this->loadUserReview($userId);
        });
    }

    private function loadUserReview(int $userId): ?ProductReview
    {
        $product = $this->getProduct();
        return ProductReview::query()->where([
            'product_id' => $product->id,
            'user_id'    => $userId,
        ])->first();
    }

    public function getProductByReview(ProductReview $productReview): ?Product
    {
        return Cache::remember(
            $this->getProductCacheKey($productReview->product_id, $productReview->user_id),
            $this->getDefaultTtl(),
            function () use ($productReview) {
                return $productReview->product;
            }
        );
    }
}
