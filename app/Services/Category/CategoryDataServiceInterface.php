<?php

namespace App\Services\Category;

use Illuminate\Http\UploadedFile;

interface CategoryDataServiceInterface
{
    public function fromArray(array $data): void;

    public function toArray(): array;

    public function getTitle(): string;

    public function setTitle(string $title): void;

    public function getCode(): string;

    public function setCode(string $code): void;

    public function getPreviewImage(): ?UploadedFile;

    public function setPreviewImage(UploadedFile $previewImage): void;

    public function getPreviewImageUrl(): ?string;

    public function setPreviewImageUrl(string $previewImageUrl): void;

    public function clearPreviewImageUrl(): void;

    public function getPreviewImageClear(): bool;

    public function setPreviewImageClear(bool $previewImageClear): void;

    public function getActive(): bool;

    public function setActive(bool $active): void;

    public function getSort(): int;

    public function setSort(int $sort): void;

    public function getParentId(): ?int;

    public function setParentId(int $parentId): void;
}
