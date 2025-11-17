<?php

namespace App\Http\Controllers\Category;

use App\Http\Controllers\Controller;
use App\Http\Requests\Category\StoreRequest;
use App\Services\Category\CategoryDataService;
use App\Services\Category\CategoryService;
use Illuminate\Http\RedirectResponse;

class StoreController extends Controller
{
    public function __invoke(StoreRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $categoryService = new CategoryService(categoryDataService: new CategoryDataService($data));
        $categoryService->storeCategory();
        return redirect()->route('category.index');
    }
}
