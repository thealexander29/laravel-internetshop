<?php

namespace App\Models;

use App\Http\Filters\BannerFilter;
use App\Models\Traits\WithActive;
use App\Models\Traits\WithFilterData;
use App\Services\Banner\BannerService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Banner extends Model
{
    use HasFactory;
    use WithActive;
    use WithFilterData;

    private const ENTITY_NAME = 'banner';
    private const AVAILABLE_SORTS = [
        'id',
        'title',
        'product_id',
        'category_id',
        'type',
        'active',
        'sort',
        'created_at',
        'updated_at',
    ];
    public const TYPE_MAIN = 'main';
    public const TYPE_TILE = 'tile';
    public const TYPE_SECTION = 'section';
    public const TYPE_NEW_ITEM = 'new_item';
    public const TYPE_AUTHOR = 'author';
    public const TYPE_CATALOG = 'catalog';

    protected $table = 'banners';
    protected $guarded = false;
    private ?BannerService $bannerService = null;
    private ?BannerService $emptyBannerService = null;

    private function initService(): void
    {
        $this->bannerService = new BannerService($this);
    }

    public function getService(): BannerService
    {
        if ($this->bannerService === null) {
            $this->initService();
        }
        return $this->bannerService;
    }

    private function initEmptyService(): void
    {
        $this->emptyBannerService = new BannerService();
    }

    public function getEmptyService(): BannerService
    {
        if ($this->emptyBannerService === null) {
            $this->initEmptyService();
        }
        return $this->emptyBannerService;
    }

    public static function getFilter(array $data): BannerFilter
    {
        return app()->make(BannerFilter::class, ['queryParams' => array_filter($data)]);
    }

    public static function getTypes(): array
    {
        return [
            self::TYPE_MAIN     => self::TYPE_MAIN,
            self::TYPE_TILE     => self::TYPE_TILE,
            self::TYPE_SECTION  => self::TYPE_SECTION,
            self::TYPE_NEW_ITEM => self::TYPE_NEW_ITEM,
            self::TYPE_AUTHOR   => self::TYPE_AUTHOR,
            self::TYPE_CATALOG  => self::TYPE_CATALOG,
        ];
    }

    public static function getDefaultType(): string
    {
        return self::TYPE_MAIN;
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getProduct(): ?Product
    {
        $service = $this->getEmptyService();
        return $service->getProduct($this);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getCategory(): ?Category
    {
        $service = $this->getEmptyService();
        return $service->getCategory($this);
    }

    public function getImageUrlAttribute(): string
    {
        return $this->getService()->getImageUrl($this->image);
    }
}
