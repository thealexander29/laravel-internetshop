<?php

namespace App\Http\Controllers\Category;

use App\Http\Controllers\Controller;
use App\Http\Requests\Category\UpdateRequest;
use App\Models\Category;
use App\Services\Category\CategoryDataService;
use App\Services\Category\CategoryService;
use Illuminate\Http\RedirectResponse;

class UpdateController extends Controller
{
    public function __invoke(UpdateRequest $request, Category $category): RedirectResponse
    {
        $data = $request->validated();
        $categoryService = new CategoryService($category, new CategoryDataService($data));
        $category = $categoryService->updateCategory();
        return redirect()->route('category.show', compact('category'));
    }
}
