<?php

namespace App\Services\Product;

use Illuminate\Http\UploadedFile;

class ProductDataService implements ProductDataServiceInterface
{
    private string $title;
    private string $description;
    private string $content;
    private string $sku;
    private ?UploadedFile $preview_image;
    private ?string $preview_image_url;
    private bool $preview_image_clear;
    private ?int $price;
    private ?int $old_price;
    private ?int $count;
    private bool $new;
    private bool $hit;
    private bool $active;
    private ?int $sort;
    private ?int $category_id;
    private array $tag_ids = [];
    private array $color_ids = [];
    private ?int $group_id;
    private array $product_images = [];
    private array $product_images_clear = [];

    public function __construct(?array $data = [])
    {
        if (empty($data) === false) {
            $this->fromArray($data);
        }
    }

    public function fromArray(array $data): void
    {
        $this->title = $data['title'];
        $this->description = $data['description'];
        $this->content = $data['content'];
        $this->sku = $data['sku'];
        $this->preview_image = $data['preview_image'] ?? null;
        $this->preview_image_url = $data['preview_image_url'] ?? null;
        $this->preview_image_clear = $data['preview_image_clear'] ?? false;
        $this->price = $data['price'] ?? null;
        $this->old_price = $data['old_price'] ?? null;
        $this->count = $data['count'] ?? null;
        $this->new = $data['new'] ?? false;
        $this->hit = $data['hit'] ?? false;
        $this->active = $data['active'] ?? false;
        $this->sort = $data['sort'] ?? 0;
        $this->category_id = $data['category_id'] ?? null;
        $this->tag_ids = $data['tag_ids'] ?? [];
        $this->color_ids = $data['color_ids'] ?? [];
        $this->group_id = $data['group_id'] ?? null;
        $this->product_images = $data['product_images'] ?? [];
        $this->product_images_clear = $data['product_images_clear'] ?? [];
    }

    public function toArray(): array
    {
        return [
            'title'                => $this->getTitle(),
            'description'          => $this->getDescription(),
            'content'              => $this->getContent(),
            'sku'                  => $this->getSku(),
            'preview_image'        => $this->getPreviewImage(),
            'preview_image_url'    => $this->getPreviewImageUrl(),
            'preview_image_clear'  => $this->getPreviewImageClear(),
            'price'                => $this->getPrice(),
            'old_price'            => $this->getOldPrice(),
            'count'                => $this->getCount(),
            'new'                  => $this->getNew(),
            'hit'                  => $this->getHit(),
            'active'               => $this->getActive(),
            'sort'                 => $this->getSort(),
            'category_id'          => $this->getCategoryId(),
            'tag_ids'              => $this->getTagIds(),
            'color_ids'            => $this->getColorIds(),
            'group_id'             => $this->getGroupId(),
            'product_images'       => $this->getProductImages(),
            'product_images_clear' => $this->getProductImagesClear(),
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

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function getContent(): string
    {
        return $this->content;
    }

    public function setContent(string $content): void
    {
        $this->content = $content;
    }

    public function getSku(): string
    {
        return $this->sku;
    }

    public function setSku(string $sku): void
    {
        $this->sku = $sku;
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

    public function getPrice(): ?int
    {
        return $this->price;
    }

    public function setPrice(int $price): void
    {
        $this->price = $price;
    }

    public function getOldPrice(): ?int
    {
        return $this->old_price;
    }

    public function setOldPrice(int $oldPrice): void
    {
        $this->old_price = $oldPrice;
    }

    public function getCount(): ?int
    {
        return $this->count;
    }

    public function setCount(int $count): void
    {
        $this->count = $count;
    }

    public function getNew(): bool
    {
        return $this->new;
    }

    public function setNew(bool $new): void
    {
        $this->new = $new;
    }

    public function getHit(): bool
    {
        return $this->hit;
    }

    public function setHit(bool $hit): void
    {
        $this->hit = $hit;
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

    public function getCategoryId(): ?int
    {
        return $this->category_id;
    }

    public function setCategoryId(int $categoryId): void
    {
        $this->category_id = $categoryId;
    }

    public function getTagIds(): array
    {
        return $this->tag_ids;
    }

    public function setTagIds(array $tagIds): void
    {
        $this->tag_ids = $tagIds;
    }

    public function getColorIds(): array
    {
        return $this->color_ids;
    }

    public function setColorIds(array $colorIds): void
    {
        $this->color_ids = $colorIds;
    }

    public function getGroupId(): ?int
    {
        return $this->group_id;
    }

    public function setGroupId(int $groupId): void
    {
        $this->group_id = $groupId;
    }

    public function getProductImages(): array
    {
        return $this->product_images;
    }

    public function setProductImages(array $productImages): void
    {
        $this->product_images = $productImages;
    }

    public function getProductImagesClear(): array
    {
        return $this->product_images_clear;
    }

    public function setProductImagesClear(array $productImagesClear): void
    {
        $this->product_images_clear = $productImagesClear;
    }
}
