<?php

namespace App\Http\Controllers\API\Product;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;

class IndexController extends Controller
{
    public function __invoke(): Collection
    {
        return Product::all();
    }
}
