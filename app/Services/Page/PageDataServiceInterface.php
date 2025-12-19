<?php

namespace App\Services\Page;

use Illuminate\Http\UploadedFile;

interface PageDataServiceInterface
{
    public function fromArray(array $data): void;

    public function toArray(): array;

    public function getTitle(): string;

    public function setTitle(string $title): void;

    public function getCode(): string;

    public function setCode(string $code): void;

    public function getBackgroundImage(): ?UploadedFile;

    public function setBackgroundImage(UploadedFile $backgroundImage): void;

    public function getBackgroundImageUrl(): ?string;

    public function setBackgroundImageUrl(string $backgroundImageUrl): void;

    public function clearBackgroundImageUrl(): void;

    public function getBackgroundImageClear(): bool;

    public function setBackgroundImageClear(bool $backgroundImageClear): void;

    public function getParentId(): ?int;

    public function setParentId(int $parentId): void;

    public function getContent(): ?string;

    public function setContent(string $content): void;
}
