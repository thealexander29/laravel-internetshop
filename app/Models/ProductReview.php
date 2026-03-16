<?php

namespace App\Models;

use App\Http\Filters\ProductReviewFilter;
use App\Models\Traits\WithActive;
use App\Models\Traits\WithFilterData;
use App\Services\Product\ProductReviewService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;

class ProductReview extends Model
{
    use HasFactory;
    use WithActive;
    use WithFilterData;

    const ENTITY_NAME = 'product_review';
    const AVAILABLE_SORTS = [
        'id',
        'title',
        'product_id',
        'user_name',
        'rating',
        'active',
        'created_at',
        'updated_at',
    ];
    protected $table = 'product_reviews';
    protected $guarded = false;
    private ?ProductReviewService $productReviewService = null;
    private ?ProductReviewService $emptyProductReviewService = null;

    public function initService(): void
    {
        $this->productReviewService = new ProductReviewService($this);
    }

    public function getService(): ProductReviewService
    {
        if ($this->productReviewService === null) {
            $this->initService();
        }
        return $this->productReviewService;
    }

    public function initEmptyService(): void
    {
        $this->emptyProductReviewService = new ProductReviewService();
    }

    public function getEmptyService(): ProductReviewService
    {
        if ($this->emptyProductReviewService === null) {
            $this->initEmptyService();
        }
        return $this->emptyProductReviewService;
    }

    public static function getFilter(array $data): ProductReviewFilter
    {
        return app()->make(ProductReviewFilter::class, ['queryParams' => array_filter($data)]);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getProduct(): ?Product
    {
        $service = $this->getEmptyService();
        return Cache::remember(
            $service->getProductCacheKey($this->product_id, $this->user_id),
            $service->getDefaultTtl(),
            function () {
                return $this->product;
            }
        );
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
