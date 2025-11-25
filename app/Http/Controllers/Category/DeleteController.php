<?php

namespace App\Http\Controllers\Category;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\Category\CategoryService;
use Illuminate\Http\RedirectResponse;

class DeleteController extends Controller
{
    public function __invoke(Category $category): RedirectResponse
    {
        $categoryService = new CategoryService($category);
        $categoryService->deleteCategory();
        return redirect()->route('category.index');
    }
}
