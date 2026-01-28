<?php

namespace App\Models;

use App\Http\Filters\BannerFilter;
use App\Models\Traits\WithActive;
use App\Models\Traits\WithFilterData;
use App\Services\Banner\BannerService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Banner extends Model
{
    use WithActive;
    use WithFilterData;

    const TYPE_MAIN = 'main';
    const TYPE_TILE = 'tile';
    const TYPE_SECTION = 'section';
    const TYPE_NEW_ITEM = 'new_item';
    const TYPE_AUTHOR = 'author';
    const TYPE_CATALOG = 'catalog';

    protected $table = 'banners';
    protected $guarded = false;
    private ?BannerService $bannerService = null;

    public function initBannerService(): void
    {
        $this->bannerService = new BannerService($this);
    }

    public function getBannerService(): BannerService
    {
        if ($this->bannerService === null) {
            $this->initBannerService();
        }
        return $this->bannerService;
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

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function getImageUrlAttribute(): string
    {
        return $this->getBannerService()->getImageUrl($this->image);
    }
}
