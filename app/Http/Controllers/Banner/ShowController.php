<?php

namespace App\Http\Controllers\Banner;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\View\View;

class ShowController extends Controller
{
    public function __invoke(Banner $banner): View
    {
        return view('banner.show', compact('banner'));
    }
}
