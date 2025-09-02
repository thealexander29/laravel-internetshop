<?php

namespace App\Http\Controllers\API\Shipping;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\Shipping\IndexRequest;
use App\Http\Resources\Shipping\ShippingResource;
use App\Models\Shipping;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class IndexController extends Controller
{
    public function __invoke(IndexRequest $request): JsonResponse|AnonymousResourceCollection
    {
        $request->validated();
        $shippings = Shipping::all();
        return ShippingResource::collection($shippings);
    }
}
