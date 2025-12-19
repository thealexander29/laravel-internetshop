<?php

namespace App\Http\Controllers\Page;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\View\View;

class ShowController extends Controller
{
    public function __invoke(Page $page): View
    {
        return view('page.show', compact('page'));
    }
}
