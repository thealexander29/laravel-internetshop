<?php

namespace App\Services\Banner;

use Illuminate\Http\UploadedFile;

interface BannerDataServiceInterface
{
    public function fromArray(array $data): void;

    public function toArray(): array;

    public function getTitle(): string;

    public function setTitle(string $title): void;

    public function getImage(): ?UploadedFile;

    public function setImage(UploadedFile $image): void;

    public function getImageUrl(): ?string;

    public function setImageUrl(string $imageUrl): void;

    public function clearImageUrl(): void;

    public function getImageClear(): bool;

    public function setImageClear(bool $imageClear): void;

    public function getContent(): ?string;

    public function setContent(string $content): void;

    public function getButtonText(): ?string;

    public function setButtonText(string $buttonText): void;

    public function getButtonUrl(): ?string;

    public function setButtonUrl(string $buttonUrl): void;

    public function getProductId(): ?int;

    public function setProductId(int $productId): void;

    public function getCategoryId(): ?int;

    public function setCategoryId(int $categoryId): void;

    public function getType(): ?string;

    public function setType(string $type): void;

    public function getActive(): bool;

    public function setActive(bool $active): void;

    public function getSort(): int;

    public function setSort(int $sort): void;
}
