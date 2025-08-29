<?php

namespace App\Http\Controllers\API\Cart;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\Cart\IndexRequest;
use App\Http\Resources\Cart\CartResource;
use App\Services\Cart\CartService;

class IndexController extends Controller
{

    public function __invoke(IndexRequest $request): CartResource
    {
        $data = $request->validated();
        $cartService = new CartService($data['cart'] ?? []);
        return new CartResource($cartService);
    }
}
