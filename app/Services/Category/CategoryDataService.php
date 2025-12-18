<?php

namespace App\Services\Category;

use Illuminate\Http\UploadedFile;

class CategoryDataService implements CategoryDataServiceInterface
{
    private string $title;
    private string $code;
    private ?UploadedFile $preview_image;
    private ?string $preview_image_url;
    private bool $preview_image_clear;
    private ?UploadedFile $background_image;
    private ?string $background_image_url;
    private bool $background_image_clear;
    private bool $active;
    private ?int $sort;
    private ?int $parent_id;

    public function __construct(?array $data = [])
    {
        if (empty($data) === false) {
            $this->fromArray($data);
        }
    }

    public function fromArray(array $data): void
    {
        $this->title = $data['title'];
        $this->code = $data['code'];
        $this->preview_image = $data['preview_image'] ?? null;
        $this->preview_image_url = $data['preview_image_url'] ?? null;
        $this->preview_image_clear = $data['preview_image_clear'] ?? false;
        $this->background_image = $data['background_image'] ?? null;
        $this->background_image_url = $data['background_image_url'] ?? null;
        $this->background_image_clear = $data['background_image_clear'] ?? false;
        $this->active = $data['active'] ?? false;
        $this->sort = $data['sort'] ?? 0;
        $this->parent_id = $data['parent_id'] ?? null;
    }

    public function toArray(): array
    {
        return [
            'title'                  => $this->getTitle(),
            'code'                   => $this->getCode(),
            'preview_image'          => $this->getPreviewImage(),
            'preview_image_url'      => $this->getPreviewImageUrl(),
            'preview_image_clear'    => $this->getPreviewImageClear(),
            'background_image'       => $this->getBackgroundImage(),
            'background_image_url'   => $this->getBackgroundImageUrl(),
            'background_image_clear' => $this->getBackgroundImageClear(),
            'active'                 => $this->getActive(),
            'sort'                   => $this->getSort(),
            'parent_id'              => $this->getParentId(),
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

    public function getCode(): string
    {
        return $this->code;
    }

    public function setCode(string $code): void
    {
        $this->code = $code;
    }

    public function getPreviewImage(): ?UploadedFile
    {
        return $this->preview_image;
    }

    public function setPreviewImage(UploadedFile $previewImage): void
    {
        $this->preview_image = $previewImage;
    }

    public function getPreviewImageUrl(): ?string
    {
        return $this->preview_image_url;
    }

    public function setPreviewImageUrl(string $previewImageUrl): void
    {
        $this->preview_image_url = $previewImageUrl;
    }

    public function clearPreviewImageUrl(): void
    {
        $this->preview_image_url = null;
    }

    public function getPreviewImageClear(): bool
    {
        return $this->preview_image_clear;
    }

    public function setPreviewImageClear(bool $previewImageClear): void
    {
        $this->preview_image_clear = $previewImageClear;
    }

    public function getBackgroundImage(): ?UploadedFile
    {
        return $this->background_image;
    }

    public function setBackgroundImage(UploadedFile $backgroundImage): void
    {
        $this->background_image = $backgroundImage;
    }

    public function getBackgroundImageUrl(): ?string
    {
        return $this->background_image_url;
    }

    public function setBackgroundImageUrl(string $backgroundImageUrl): void
    {
        $this->background_image_url = $backgroundImageUrl;
    }

    public function clearBackgroundImageUrl(): void
    {
        $this->background_image_url = null;
    }

    public function getBackgroundImageClear(): bool
    {
        return $this->background_image_clear;
    }

    public function setBackgroundImageClear(bool $backgroundImageClear): void
    {
        $this->background_image_clear = $backgroundImageClear;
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

    public function getParentId(): ?int
    {
        return $this->parent_id;
    }

    public function setParentId(int $parentId): void
    {
        $this->parent_id = $parentId;
    }
}
