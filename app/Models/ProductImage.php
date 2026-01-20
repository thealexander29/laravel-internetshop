<?php

namespace App\Models;

use App\Services\BaseService;
use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    protected $table = 'product_images';
    protected $guarded = false;

    public function getImageUrlAttribute(): string
    {
        $baseService = new BaseService();
        return $baseService->getImageUrl($this->file_path);
    }
}
