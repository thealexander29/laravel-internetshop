<?php

namespace App\Services\Menu;

interface MenuDataServiceInterface
{
    public function fromArray(array $data): void;

    public function toArray(): array;

    public function getTitle(): string;

    public function setTitle(string $title): void;

    public function getUrl(): string;

    public function setUrl(string $url): void;

    public function getType(): ?string;

    public function setType(string $type): void;

    public function getActive(): bool;

    public function setActive(bool $active): void;

    public function getSort(): int;

    public function setSort(int $sort): void;

    public function getParentId(): ?int;

    public function setParentId(int $parentId): void;
}
