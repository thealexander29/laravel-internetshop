<?php

namespace App\Services\Page;

use Illuminate\Http\UploadedFile;

class PageDataService implements PageDataServiceInterface
{
    private string $title;
    private string $code;
    private ?UploadedFile $background_image;
    private ?string $background_image_url;
    private bool $background_image_clear;
    private ?int $parent_id;
    private ?string $content;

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
        $this->background_image = $data['background_image'] ?? null;
        $this->background_image_url = $data['background_image_url'] ?? null;
        $this->background_image_clear = $data['background_image_clear'] ?? false;
        $this->parent_id = $data['parent_id'] ?? null;
        $this->content = $data['content'] ?? null;
    }

    public function toArray(): array
    {
        return [
            'title'                  => $this->getTitle(),
            'code'                   => $this->getCode(),
            'background_image'       => $this->getBackgroundImage(),
            'background_image_url'   => $this->getBackgroundImageUrl(),
            'background_image_clear' => $this->getBackgroundImageClear(),
            'parent_id'              => $this->getParentId(),
            'content'                => $this->getContent(),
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

    public function getParentId(): ?int
    {
        return $this->parent_id;
    }

    public function setParentId(int $parentId): void
    {
        $this->parent_id = $parentId;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function setContent(string $content): void
    {
        $this->content = $content;
    }
}
