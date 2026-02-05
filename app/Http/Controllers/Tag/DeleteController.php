<?php

namespace App\Http\Controllers\Tag;

use App\Http\Controllers\Controller;
use App\Models\Tag;
use App\Services\Tag\TagService;
use Illuminate\Http\RedirectResponse;

class DeleteController extends Controller
{
    public function __invoke(Tag $tag): RedirectResponse
    {
        $tagService = new TagService($tag);
        $tagService->deleteTag();
        return redirect()->route('tag.index');
    }
}
