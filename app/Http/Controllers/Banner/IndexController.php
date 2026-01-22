<?php

namespace App\Http\Controllers\Banner;

use App\Http\Controllers\Controller;
use App\Http\Requests\Entity\FilterRequest;
use App\Models\Banner;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(FilterRequest $request): View
    {
        $data = Banner::getData($request);
        $banners = Banner::getByData($data);
        return view('banner.index', compact('data', 'banners'));
    }
}
