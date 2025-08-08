<?php

namespace App\Http\Controllers\API\Cart;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\Cart\IndexRequest;
use App\Services\Cart\Cart;
use Illuminate\Http\JsonResponse;

class IndexController extends Controller
{

    public function __invoke(IndexRequest $request): JsonResponse
    {
        $data = $request->validated();
        $cart = new Cart($data);
        return response()->json($cart);
    }
}
