<?php

namespace App\Http\Controllers\Page;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\View\View;

class EditController extends Controller
{
    public function __invoke(Page $page): View
    {
        $pages = Page::all();
        return view('page.edit', compact('page', 'pages'));
    }
}
