<?php

namespace App\Http\Controllers\Color;

use App\Http\Controllers\Controller;
use App\Models\Color;
use App\Services\Color\ColorService;
use Illuminate\Http\RedirectResponse;

class DeleteController extends Controller
{
    public function __invoke(Color $color): RedirectResponse
    {
        $color->delete();
        $colorService = new ColorService($color);
        $colorService->deleteColor();
        return redirect()->route('color.index');
    }
}
