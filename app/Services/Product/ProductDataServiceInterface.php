<?php

namespace App\Services\Product;

use Illuminate\Http\UploadedFile;

interface ProductDataServiceInterface
{
    public function fromArray(array $data): void;

    public function toArray(): array;

    public function getTitle(): string;

    public function setTitle(string $title): void;

    public function getDescription(): string;

    public function setDescription(string $description): void;

    public function getContent(): string;

    public function setContent(string $content): void;

    public function getSku(): string;

    public function setSku(string $sku): void;

    public function getPreviewImage(): ?UploadedFile;

    public function setPreviewImage(UploadedFile $previewImage): void;

    public function getPreviewImageUrl(): ?string;

    public function setPreviewImageUrl(string $previewImageUrl): void;

    public function clearPreviewImageUrl(): void;

    public function getPreviewImageClear(): bool;

    public function setPreviewImageClear(bool $previewImageClear): void;

    public function getPrice(): ?int;

    public function setPrice(int $price): void;

    public function getOldPrice(): ?int;

    public function setOldPrice(int $oldPrice): void;

    public function getCount(): ?int;

    public function setCount(int $count): void;

    public function getNew(): bool;

    public function setNew(bool $new): void;

    public function getHit(): bool;

    public function setHit(bool $hit): void;

    public function getActive(): bool;

    public function setActive(bool $active): void;

    public function getSort(): int;

    public function setSort(int $sort): void;

    public function getCategoryId(): ?int;

    public function setCategoryId(int $categoryId): void;

    public function getTagIds(): array;

    public function setTagIds(array $tagIds): void;

    public function getColorIds(): array;

    public function setColorIds(array $colorIds): void;

    public function getGroupId(): ?int;

    public function setGroupId(int $groupId): void;

    public function getProductImages(): array;

    public function setProductImages(array $productImages): void;

    public function getProductImagesClear(): array;

    public function setProductImagesClear(array $productImagesClear): void;
}
