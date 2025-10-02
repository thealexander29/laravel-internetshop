<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\UpdateRequest;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;

class UpdateController extends Controller
{
    public function __invoke(UpdateRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();
        if (isset($data['preview_image'])) {
            $data['preview_image'] = Storage::disk('public')->put('/images', $data['preview_image']);
        } else {
            $data['preview_image'] = $product->preview_image;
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
        $product->tags()->withTimeStamps()->sync($tagIds);
        $product->colors()->withTimeStamps()->sync($colorIds);
        foreach ($product->productImages as $productImage) {
            $productImage->delete();
        }
        foreach ($productImages as $productImage) {
            $filePath = Storage::disk('public')->put('/images', $productImage);
            ProductImage::create([
                'file_path'    => $filePath,
                'product_id'   => $product->id,
            ]);
        }
        $product->update($data);
        return redirect()->route('product.show', compact('product'));
    }
}
