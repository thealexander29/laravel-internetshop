<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\StoreRequest;
use App\Models\ColorProduct;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductTag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class StoreController extends Controller
{
    public function __invoke(StoreRequest $request): RedirectResponse
    {
        $data = $request->validated();
        if (isset($data['preview_image'])) {
            $data['preview_image'] = Storage::disk('public')->put('/images', $data['preview_image']);
        }
        $tagIds = $data['tags'] ?? [];
        $colorIds = $data['colors'] ?? [];
        $productImages = $data['product_images'] ?? [];
        unset($data['tags'], $data['colors'], $data['product_images']);
        if (empty($data['new'])) {
            $data['new'] = 0;
        }
        if (empty($data['hit'])) {
            $data['hit'] = 0;
        }
        if (empty($data['active'])) {
            $data['active'] = 0;
        }
        $product = Product::firstOrCreate([
            'title' => $data['title'],
        ], $data);
        foreach ($tagIds as $tagId) {
            ProductTag::firstOrCreate([
                'product_id' => $product->id,
                'tag_id'     => $tagId,
            ]);
        }
        foreach ($colorIds as $colorId) {
            ColorProduct::firstOrCreate([
                'product_id' => $product->id,
                'color_id'   => $colorId,
            ]);
        }
        foreach ($productImages as $productImage) {
            $filePath = Storage::disk('public')->put('/images', $productImage);
            ProductImage::create([
                'file_path'    => $filePath,
                'product_id'   => $product->id,
            ]);
        }
        return redirect()->route('product.index');
    }
}
