<?php

namespace App\Http\Controllers\Tag;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tag\UpdateRequest;
use App\Models\Tag;
use App\Services\Tag\TagService;
use Illuminate\Http\RedirectResponse;

class UpdateController extends Controller
{
    public function __invoke(UpdateRequest $request, Tag $tag): RedirectResponse
    {
        $data = $request->validated();
        $tagService = new TagService($tag);
        $tagService->updateTag($data);
        return redirect()->route('tag.show', compact('tag'));
    }
}
