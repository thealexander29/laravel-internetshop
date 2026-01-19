<?php

namespace App\Http\Controllers\API\Wishlist;

use App\Http\Controllers\API\BaseController;
use App\Http\Requests\API\Wishlist\IndexRequest;
use App\Http\Resources\Wishlist\WishlistResource;
use App\Services\Wishlist\WishlistService;

class IndexController extends BaseController
{

    public function __invoke(IndexRequest $request): WishlistResource
    {
        $data = $request->validated();
        $wishlistService = new WishlistService($data['wishlist']);
        return new WishlistResource($wishlistService);
    }
}
