<?php

namespace App\Http\Controllers\Tag;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tag\FilterRequest;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(FilterRequest $request): View|RedirectResponse
    {
        $data = Tag::getData($request);
        if (Tag::isValidData($data) === false) {
            return redirect()->route('tag.index');
        }
        $tags = Tag::getByData($data);
        return view('tag.index', compact('data', 'tags'));
    }
}
