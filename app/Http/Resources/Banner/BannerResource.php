<?php

namespace App\Http\Resources\Banner;

use App\Http\Resources\Category\CategoryResource;
use App\Http\Resources\Product\ProductResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BannerResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'          => $this->id,
            'title'       => $this->title,
            'image'       => $this->imageUrl,
            'content'     => $this->content,
            'button_text' => $this->button_text,
            'button_url'  => $this->button_url,
            'product'     => new ProductResource($this->product),
            'category'    => new CategoryResource($this->category),
            'type'        => $this->type,
            'active'      => $this->active,
        ];
    }
}
