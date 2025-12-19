<?php

namespace App\Http\Controllers\Main;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\User;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(): View
    {
        $countOrders = Order::count();
        $countProducts = Product::count();
        $countUsers = User::count();
        $countProductReviews = ProductReview::count();
        return view('main.index', compact(
            'countOrders',
            'countProducts',
            'countUsers',
            'countProductReviews'
        ));
    }
}
