<?php

namespace App\Models;

use App\Models\Traits\WithTree;
use App\Services\Page\PageService;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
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

    public function getBackgroundImageUrlAttribute(): string
    {
        $image = $this->background_image ?: $this->getPageService()->getDefaultBackgroundImage();
        return url("storage/{$image}");
    }
}
