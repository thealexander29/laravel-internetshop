<?php

namespace App\Http\Resources\Menu;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MenuResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'     => $this->id,
            'title'  => $this->title,
            'url'    => $this->url,
            'code'   => $this->code,
            'type'   => $this->type,
            'active' => $this->active,
            'entity' => 'menu',
        ];
    }
}
