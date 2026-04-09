<?php

namespace App\Models;

use App\Http\Filters\PageFilter;
use App\Models\Traits\WithFilterData;
use App\Models\Traits\WithTree;
use App\Services\Page\PageService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    use HasFactory;
    use WithFilterData;
    use WithTree;

    private const ENTITY_NAME = 'page';
    private const AVAILABLE_SORTS = [
        'id',
        'title',
        'code',
        'parent_id',
        'created_at',
        'updated_at',
    ];
    protected $table = 'pages';
    protected $guarded = false;
    private ?PageService $pageService = null;
    private ?PageService $emptyPageService = null;

    private function initService(): void
    {
        $this->pageService = new PageService($this);
    }

    public function getService(): PageService
    {
        if ($this->pageService === null) {
            $this->initService();
        }
        return $this->pageService;
    }

    private function initEmptyService(): void
    {
        $this->emptyPageService = new PageService();
    }

    public function getEmptyService(): PageService
    {
        if ($this->emptyPageService === null) {
            $this->initEmptyService();
        }
        return $this->emptyPageService;
    }

    public static function getFilter(array $data): PageFilter
    {
        return app()->make(PageFilter::class, ['queryParams' => array_filter($data)]);
    }

    public function getBackgroundImageUrlAttribute(): string
    {
        return $this->getService()->getBackgroundImageUrl($this->background_image);
    }
}
