<?php

namespace App\Services\Menu;

use Illuminate\Http\UploadedFile;

class MenuDataService implements MenuDataServiceInterface
{
    private string $title;
    private string $url;
    private ?string $type;
    private bool $active;
    private ?int $sort;

    public function __construct(?array $data = [])
    {
        if (empty($data) === false) {
            $this->fromArray($data);
        }
    }

    public function fromArray(array $data): void
    {
        $this->title = $data['title'];
        $this->url = $data['url'];
        $this->type = $data['type'] ?? null;
        $this->active = $data['active'] ?? false;
        $this->sort = $data['sort'] ?? 0;
    }

    public function toArray(): array
    {
        return [
            'title'  => $this->getTitle(),
            'url'    => $this->getUrl(),
            'type'   => $this->getType(),
            'active' => $this->getActive(),
            'sort'   => $this->getSort(),
        ];
    }

    public function getTitle(): string
    {
        return $this->title;
    }

    public function setTitle(string $title): void
    {
        $this->title = $title;
    }

    public function getUrl(): string
    {
        return $this->url;
    }

    public function setUrl(string $url): void
    {
        $this->url = $url;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(string $type): void
    {
        $this->type = $type;
    }

    public function getActive(): bool
    {
        return $this->active;
    }

    public function setActive(bool $active): void
    {
        $this->active = $active;
    }

    public function getSort(): int
    {
        return $this->sort ?? 0;
    }

    public function setSort(int $sort): void
    {
        $this->sort = $sort;
    }
}
