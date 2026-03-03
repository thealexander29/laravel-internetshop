<?php

namespace App\Http\Controllers\Color;

use App\Http\Controllers\Controller;
use App\Http\Requests\Color\FilterRequest;
use App\Models\Color;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(FilterRequest $request): View|RedirectResponse
    {
        $data = Color::getData($request);
        if (Color::isValidData($data) === false) {
            return redirect()->route('color.index');
        }
        $colors = Color::getByData($data);
        return view('color.index', compact('data', 'colors'));
    }
}
