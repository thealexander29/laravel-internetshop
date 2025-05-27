<?php

namespace App\Http\Controllers\Product;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\UpdateRequest;
use App\Models\Product;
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
        unset($data['tags'], $data['colors']);
        $product->tags()->withTimeStamps()->sync($tagIds);
        $product->colors()->withTimeStamps()->sync($colorIds);
        $product->update($data);
        return redirect()->route('product.show', compact('product'));
    }
}
