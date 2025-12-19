<?php

namespace App\Http\Controllers\Page;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\View\View;

class CreateController extends Controller
{
    public function __invoke(): View
    {
        $pages = Page::all();
        return view('page.create', compact('pages'));
    }
}
