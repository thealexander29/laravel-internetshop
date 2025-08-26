<?php

namespace App\Http\Controllers\API\Shipping;

use App\Http\Controllers\Controller;
use App\Http\Resources\Shipping\ShippingResource;
use App\Models\Shipping;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class IndexController extends Controller
{
    public function __invoke(): JsonResponse|AnonymousResourceCollection
    {
        $shippings = Shipping::all();
        return ShippingResource::collection($shippings);
    }
}
