<?php

namespace App\Http\Controllers\Color;

use App\Http\Controllers\Controller;
use App\Http\Requests\Color\UpdateRequest;
use App\Models\Color;
use App\Services\Color\ColorService;
use Illuminate\Http\RedirectResponse;

class UpdateController extends Controller
{
    public function __invoke(UpdateRequest $request, Color $color): RedirectResponse
    {
        $data = $request->validated();
        $colorService = new ColorService($color);
        $colorService->updateColor($data);
        return redirect()->route('color.show', compact('color'));
    }
}
