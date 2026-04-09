<?php

namespace App\Models;

use App\Services\Product\ProductService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderProduct extends Model
{
    use HasFactory;
    protected $table = 'order_products';
    protected $guarded = false;
    private ?ProductService $productService = null;
    private ?ProductService $emptyProductService = null;

    private function initProductService(): void
    {
        $this->productService = new ProductService($this->getProduct());
    }

    public function getProductService(): ProductService
    {
        if ($this->productService === null) {
            $this->initProductService();
        }
        return $this->productService;
    }

    private function initEmptyProductService(): void
    {
        $this->emptyProductService = new ProductService();
    }

    public function getEmptyProductService(): ProductService
    {
        if ($this->emptyProductService === null) {
            $this->initEmptyProductService();
        }
        return $this->emptyProductService;
    }

    public function getProduct(): ?Product
    {
        return $this->product_id ? $this->getEmptyProductService()->getProductById($this->product_id) : null;
    }

    public function getImageUrlAttribute(): string
    {
        return $this->getProductService()->getImageUrl($this->preview_image);
    }

    public function getShowUrlAttribute(): ?string
    {
        return $this->getProductService()->getShowUrl();
    }
}
