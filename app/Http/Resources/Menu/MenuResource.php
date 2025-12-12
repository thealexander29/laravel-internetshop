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
            'type'   => $this->getType(),
            'active' => $this->active,
            'entity' => $this->getEntity(),
        ];
    }

    protected function getEntity(): string
    {
        return strtolower(str_replace('App\Models\\', '', get_class($this->resource)));
    }

    protected function getType(): string
    {
        return match (get_class($this->resource)) {
            'App\Models\Category' => Menu::TYPE_CATALOG,
            default               => $this->type,
        };
    }
}
