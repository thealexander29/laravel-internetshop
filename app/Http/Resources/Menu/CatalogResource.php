<?php

namespace App\Http\Resources\Menu;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: "CatalogResource",
    title: "Пункт меню каталога",
    description: "Ресурс пункта меню",
    required: ["id", "title", "url", "type"],
    properties: [
        new OA\Property(property: "id", description: "ID", type: "integer", example: 7),
        new OA\Property(property: "title", description: "Заголовок", type: "string", example: "Мужская одежда"),
        new OA\Property(property: "url", description: "Ссылка", type: "string"),
        new OA\Property(property: "code", description: "Код", type: "string", example: "men_clotles"),
        new OA\Property(property: "type", description: "Тип", type: "string", example: "catalog"),
        new OA\Property(property: "active", description: "Активность", type: "boolean", example: 1),
        new OA\Property(property: "entity", description: "Сущность", type: "string", example: "category"),
    ]
)]
class CatalogResource extends JsonResource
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
            'type'   => Menu::TYPE_CATALOG,
            'active' => $this->active,
            'entity' => 'category',
        ];
    }
}
