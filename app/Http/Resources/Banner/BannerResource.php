<?php

namespace App\Http\Resources\Banner;

use App\Http\Resources\Category\CategoryResource;
use App\Http\Resources\Product\ShowProductResource;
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
            'image_url'   => $this->imageUrl,
            'content'     => $this->content,
            'button_text' => $this->button_text,
            'button_url'  => $this->button_url,
            'product'     => new ShowProductResource($this->getProduct()),
            'category'    => new CategoryResource($this->getCategory()),
            'type'        => $this->type,
            'active'      => $this->active,
        ];
    }
}
