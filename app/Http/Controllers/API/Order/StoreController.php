<?php

namespace App\Http\Controllers\API\Order;

use App\Http\Controllers\Controller;
use App\Http\Requests\API\Order\StoreRequest;
use App\Http\Resources\Order\OrderResource;
use App\Models\Order;
use App\Models\OrderContact;
use App\Models\OrderProduct;
use App\Models\User;
use App\Services\Cart\CartService;
use App\Services\Order\OrderService;
use Illuminate\Support\Facades\Hash;

class StoreController extends Controller
{
    public function __invoke(StoreRequest $request): OrderResource
    {
        $data = $request->validated();
        $order = Order::create([
            'user_id'     => auth()->user()->id,
            'shipping_id' => $data['shipping_id'],
            'payment_id'  => $data['payment_id'],
            'total_price' => $data['total_price'],
        ]);
        $orderProducts = [];
        $orderService = new OrderService($data);
        foreach ($orderService->getCartService()->getCart() as $item) {
            $product = $item['product'];
            $orderProduct = OrderProduct::create([
                'order_id'    => $order->id,
                'product_id'  => $product['id'],
                'title'       => $product['title'],
                'price'       => $product['price'],
                'quantity'    => $item['quantity'],
                'price_total' => $product['price'] * $item['quantity'],
            ]);
            $orderProducts[$orderProduct->id] = $orderProduct;
        }
        $orderContact = OrderContact::create([
            'order_id'   => $order->id,
            'name'       => $data['name'],
            'surname'    => $data['surname'] ?? '',
            'patronymic' => $data['patronymic'] ?? '',
            'email'      => $data['email'],
            'address'    => $data['address'],
        ]);
        return new OrderResource($order);
    }
}
