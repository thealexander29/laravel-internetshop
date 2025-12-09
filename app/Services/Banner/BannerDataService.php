<?php

namespace App\Services\Banner;

use Illuminate\Http\UploadedFile;

class BannerDataService implements BannerDataServiceInterface
{
    private string $title;
    private ?UploadedFile $image;
    private ?string $image_url;
    private bool $image_clear;
    private ?string $content;
    private ?string $button_text;
    private ?string $button_url;
    private ?int $product_id;
    private ?int $category_id;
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
        $this->image = $data['image'] ?? null;
        $this->image_url = $data['image_url'] ?? null;
        $this->image_clear = $data['image_clear'] ?? false;
        $this->content = $data['content'] ?? null;
        $this->button_text = $data['button_text'] ?? null;
        $this->button_url = $data['button_url'] ?? null;
        $this->product_id = $data['product_id'] ?? null;
        $this->category_id = $data['category_id'] ?? null;
        $this->type = $data['type'] ?? null;
        $this->active = $data['active'] ?? false;
        $this->sort = $data['sort'] ?? 0;
    }

    public function toArray(): array
    {
        return [
            'title'       => $this->getTitle(),
            'image'       => $this->getImage(),
            'image_url'   => $this->getImageUrl(),
            'image_clear' => $this->getImageClear(),
            'content'     => $this->getContent(),
            'button_text' => $this->getButtonText(),
            'button_url'  => $this->getButtonUrl(),
            'product_id'  => $this->getProductId(),
            'category_id' => $this->getCategoryId(),
            'type'        => $this->getType(),
            'active'      => $this->getActive(),
            'sort'        => $this->getSort(),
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

    public function getImage(): ?UploadedFile
    {
        return $this->image;
    }

    public function setImage(UploadedFile $image): void
    {
        $this->image = $image;
    }

    public function getImageUrl(): ?string
    {
        return $this->image_url;
    }

    public function setImageUrl(string $imageUrl): void
    {
        $this->image_url = $imageUrl;
    }

    public function clearImageUrl(): void
    {
        $this->image_url = null;
    }

    public function getImageClear(): bool
    {
        return $this->image_clear;
    }

    public function setImageClear(bool $imageClear): void
    {
        $this->image_clear = $imageClear;
    }

    public function getContent(): ?string
    {
        return $this->content;
    }

    public function setContent(string $content): void
    {
        $this->content = $content;
    }

    public function getButtonText(): ?string
    {
        return $this->button_text;
    }

    public function setButtonText(string $buttonText): void
    {
        $this->button_text = $buttonText;
    }

    public function getButtonUrl(): ?string
    {
        return $this->button_url;
    }

    public function setButtonUrl(string $buttonUrl): void
    {
        $this->button_url = $buttonUrl;
    }

    public function getProductId(): ?int
    {
        return $this->product_id;
    }

    public function setProductId(int $productId): void
    {
        $this->product_id = $productId;
    }

    public function getCategoryId(): ?int
    {
        return $this->category_id;
    }

    public function setCategoryId(int $categoryId): void
    {
        $this->category_id = $categoryId;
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
