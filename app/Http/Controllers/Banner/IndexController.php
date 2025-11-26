<?php

namespace App\Http\Controllers\Banner;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(): View
    {
        $banners = Banner::all();
        return view('banner.index', compact('banners'));
    }
}
