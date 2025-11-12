<?php

namespace App\Models;

use App\Services\Product\ProductService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderProduct extends Model
{
    protected $table = 'order_products';
    protected $guarded = false;
    private ?ProductService $productService = null;

    public function initProductService(): void
    {
        $this->productService = new ProductService($this->product);
    }

    public function getProductService(): ProductService
    {
        if ($this->productService === null) {
            $this->initProductService();
        }
        return $this->productService;
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getImageUrlAttribute(): string
    {
        $image = $this->preview_image ?: $this->getProductService()->getDefaultImage();
        return url("storage/{$image}");
    }
}
