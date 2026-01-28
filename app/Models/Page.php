<?php

namespace App\Models;

use App\Http\Filters\PageFilter;
use App\Models\Traits\WithFilterData;
use App\Models\Traits\WithTree;
use App\Services\Page\PageService;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use WithFilterData;
    use WithTree;

    protected $table = 'pages';
    protected $guarded = false;

    public function initPageService(): void
    {
        $this->pageService = new PageService($this);
    }

    public function getPageService(): PageService
    {
        if ($this->pageService === null) {
            $this->initPageService();
        }
        return $this->pageService;
    }

    public static function getFilter(array $data): PageFilter
    {
        return app()->make(PageFilter::class, ['queryParams' => array_filter($data)]);
    }

    public function getBackgroundImageUrlAttribute(): string
    {
        return $this->getPageService()->getBackgroundImageUrl($this->background_image);
    }
}
