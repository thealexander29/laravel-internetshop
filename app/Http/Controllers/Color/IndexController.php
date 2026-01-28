<?php

namespace App\Http\Controllers\Color;

use App\Http\Controllers\Controller;
use App\Http\Requests\EntityFilterRequest;
use App\Models\Color;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(EntityFilterRequest $request): View
    {
        $data = Color::getData($request);
        $colors = Color::getByData($data);
        return view('color.index', compact('data', 'colors'));
    }
}
