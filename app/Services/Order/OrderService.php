<?php

namespace App\Services\Order;

use App\Jobs\Order\StoreJob;
use App\Models\Order;
use App\Models\OrderContact;
use App\Models\OrderProduct;
use App\Services\BaseService;
use App\Services\Cart\CartService;
use App\Services\Payment\AbstractPaymentService;
use App\Services\Payment\AllPaymentsService;
use App\Services\Shipping\AbstractShippingService;
use App\Services\Shipping\AllShippingsService;
use App\Services\Traits\WithErrors;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderService extends BaseService implements OrderServiceInterface
{
    use WithErrors;

    private ?Order $order = null;
    private OrderDataService $orderDataService;
    private CartService $cartService;
    private ?AbstractShippingService $shippingService = null;
    private ?AbstractPaymentService $paymentService = null;
    private OrderStatusService $orderStatusService;
    private PaymentStatusService $paymentStatusService;

    public function __construct(?Order $order = null, ?OrderDataService $orderDataService = null)
    {
        if ($order) {
            $this->initFromOrder($order, $orderDataService);
            return;
        }
        if ($orderDataService === null) {
            $orderDataService = new OrderDataService();
        }
        $this->initFromOrderDataService($orderDataService);
    }

    private function initFromOrder(Order $order, ?OrderDataService $orderDataService = null): void
    {
        $this->setOrder($order);
        if ($orderDataService) {
            $this->setDefaultData($order, $orderDataService);
        } else {
            $orderDataService = new OrderDataService($this->getDataFromOrder($order));
        }
        $this->initFromOrderDataService($orderDataService);
    }

    private function setDefaultData(Order $order, OrderDataService $orderDataService): void
    {
        if (empty($orderDataService->getCart()) && empty($order->cart) === false) {
            $orderDataService->setCart($order->cart);
        }
        if ($orderDataService->getUserId() === null && $order->user_id !== null) {
            $orderDataService->setUserId($order->user_id);
        }
        if ($orderDataService->getContactName() === null && $order->contact?->name !== null) {
            $orderDataService->setContactName($order->contact->name);
        }
        if ($orderDataService->getContactSurname() === null && $order->contact?->surname !== null) {
            $orderDataService->setContactSurname($order->contact->surname);
        }
        if ($orderDataService->getContactPatronymic() === null && $order->contact?->patronymic !== null) {
            $orderDataService->setContactPatronymic($order->contact->patronymic);
        }
        if ($orderDataService->getContactEmail() === null && $order->contact?->email !== null) {
            $orderDataService->setContactEmail($order->contact->email);
        }
    }

    private function getDataFromOrder(Order $order): array
    {
        return [
            'cart'               => $order->cart,
            'shipping_id'        => $order->shipping_id,
            'payment_id'         => $order->payment_id,
            'user_id'            => $order->user_id,
            'contact_name'       => $order->contact?->name,
            'contact_surname'    => $order->contact?->surname,
            'contact_patronymic' => $order->contact?->patronymic,
            'contact_email'      => $order->contact?->email,
            'contact_address'    => $order->contact?->address,
        ];
    }

    private function initFromOrderDataService(OrderDataService $orderDataService): void
    {
        $this->setOrderDataService($orderDataService);
        $this->initCartService();
        $this->initShippingService();
        $this->initPaymentService();
        $this->initOrderStatusService();
        $this->initPaymentStatusService();
    }

    private function setOrderDataService(OrderDataService $orderDataService): void
    {
        $this->orderDataService = $orderDataService;
    }

    private function initCartService(): void
    {
        $this->cartService = new CartService($this);
    }

    private function initShippingService(): void
    {
        $shippingId = $this->getOrderDataService()->getShippingId();
        if ($shippingId === null) {
            return;
        }
        $allShippingsService = new AllShippingsService($this);
        $shipping = $allShippingsService->getShippingById($shippingId);
        if (empty($shipping)) {
            return;
        }
        $shippingService = $allShippingsService->getShippingServiceByCode($shipping->code);
        if ($shippingService && $shippingService->isValid()) {
            $this->shippingService = $shippingService;
            $this->shippingService->setShipping($shipping);
        }
    }

    private function initPaymentService(): void
    {
        $paymentId = $this->getOrderDataService()->getPaymentId();
        if ($paymentId === null) {
            return;
        }
        $allPayments = new AllPaymentsService($this);
        $payment = $allPayments->getPaymentById($paymentId);
        if (empty($payment)) {
            return;
        }
        $paymentService = $allPayments->getPaymentServiceByCode($payment->code);
        if ($paymentService && $paymentService->isValid()) {
            $this->paymentService = $paymentService;
            $this->paymentService->setPayment($payment);
        }
    }

    private function initOrderStatusService(): void
    {
        $this->orderStatusService = new OrderStatusService($this);
    }

    private function initPaymentStatusService(): void
    {
        $this->paymentStatusService = new PaymentStatusService($this);
    }

    public function getOrder(): ?Order
    {
        return $this->order;
    }

    public function setOrder(Order $order): void
    {
        $this->order = $order;
    }

    public function getOrderDataService(): OrderDataService
    {
        return $this->orderDataService;
    }

    public function getCartService(): CartService
    {
        return $this->cartService;
    }

    public function getShippingService(): ?AbstractShippingService
    {
        return $this->shippingService;
    }

    public function getPaymentService(): ?AbstractPaymentService
    {
        return $this->paymentService;
    }

    public function getOrderStatusService(): OrderStatusService
    {
        return $this->orderStatusService;
    }

    public function getPaymentStatusService(): PaymentStatusService
    {
        return $this->paymentStatusService;
    }

    public function isValid(): bool
    {
        return $this->isValidCart() && $this->isValidShipping() && $this->isValidPayment() && empty($this->getErrors());
    }

    private function isValidCart(): bool
    {
        if ($this->getCartService()->isValid() === false) {
            $this->addError('cart', 'Корзина пуста');
            return false;
        }
        return true;
    }

    private function isValidShipping(): bool
    {
        $shippingService = $this->getShippingService();
        if ($shippingService === null) {
            $this->addError('shipping_id', 'Неверный способ доставки');
            return false;
        }
        if ($shippingService->isValid() === false) {
            $this->addError('shipping_id', 'Способ доставки не действует для данного заказа');
            return false;
        }
        return true;
    }

    private function isValidPayment(): bool
    {
        $paymentService = $this->getPaymentService();
        if ($paymentService === null) {
            $this->addError('payment_id', 'Неверный способ оплаты');
            return false;
        }
        if ($paymentService->isValid() === false) {
            $this->addError('payment_id', 'Способ оплаты не действует для данного заказа');
            return false;
        }
        return true;
    }

    public function isValidData(): bool
    {
        if ($this->isValid() === false) {
            return false;
        }
        if ($this->getShippingService()->needAddress() && empty($this->getOrderDataService()->getContactAddress())) {
            $this->addError('contact_address', 'Адрес обязателен для выбранного способа доставки');
            return false;
        }
        return true;
    }

    public function storeOrderForAuthUser(): Order|false
    {
        $this->getOrderDataService()->setUserId(auth()->user()->id);
        return $this->storeOrder();
    }

    public function storeOrder(): Order|false
    {
        if ($this->isValidData() === false) {
            return false;
        }
        try {
            DB::beginTransaction();
            $orderDataService = $this->getOrderDataService();
            $order = Order::query()->create([
                'user_id'        => $orderDataService->getUserId(),
                'shipping_id'    => $orderDataService->getShippingId(),
                'payment_id'     => $orderDataService->getPaymentId(),
                'sub_total'      => $this->getSubTotal(true),
                'discount'       => $this->getDiscount(true),
                'delivery'       => $this->getDelivery(true),
                'total'          => $this->getTotal(true),
                'status'         => $this->getOrderStatusService()->getDefaultStatus(),
                'payment_status' => $this->getPaymentStatusService()->getDefaultStatus(),
            ]);
            if (empty($order)) {
                throw new Exception('Не удалось выполнить store');
            }
            $this->setOrder($order);
            $this->storeOrderProducts();
            $this->storeOrderContacts();
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            Log::error('Не удалось создать заказ: ' . $exception->getMessage());
            $this->addError('cart', 'Создание заказа недоступно по техническим причинам');
            return false;
        }
        dispatch(new StoreJob($order, $orderDataService->getContactEmail()));
        return $order;
    }

    private function storeOrderProducts(): void
    {
        foreach ($this->getCartService()->getCart() as $item) {
            $product = $item['product'];
            OrderProduct::query()->create([
                'order_id'      => $this->getOrder()->id,
                'product_id'    => $product['id'],
                'title'         => $product['title'],
                'sku'           => $product['sku'],
                'preview_image' => $product['preview_image'],
                'price'         => $product['price'],
                'old_price'     => $product['old_price'],
                'quantity'      => $item['quantity'],
                'sub_total'     => $item['sub_total'],
                'discount'      => $item['discount'],
                'total'         => $item['total'],
            ]);
        }
    }

    private function storeOrderContacts(): void
    {
        $orderDataService = $this->getOrderDataService();
        OrderContact::query()->create([
            'order_id'   => $this->getOrder()->id,
            'name'       => $orderDataService->getContactName(),
            'surname'    => $orderDataService->getContactSurname(),
            'patronymic' => $orderDataService->getContactPatronymic(),
            'email'      => $orderDataService->getContactEmail(),
            'address'    => $orderDataService->getContactAddress(),
        ]);
    }

    public function updateOrder(): bool
    {
        $order = $this->getOrder();
        if ($this->canEdit() === false || $this->isValidData() === false) {
            return false;
        }
        try {
            DB::beginTransaction();
            $orderDataService = $this->getOrderDataService();
            if ($order->update([
                'shipping_id' => $orderDataService->getShippingId(),
                'payment_id'  => $orderDataService->getPaymentId(),
                'sub_total'   => $this->getSubTotal(true),
                'discount'    => $this->getDiscount(true),
                'delivery'    => $this->getDelivery(true),
                'total'       => $this->getTotal(true),
            ]) === false) {
                throw new Exception('Не удалось выполнить update');
            }
            $this->updateOrderContacts();
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        return true;
    }

    private function updateOrderContacts(): void
    {
        $order = $this->getOrder();
        if (empty($order->contact)) {
            $this->storeOrderContacts();
            return;
        }
        $orderDataService = $this->getOrderDataService();
        $order->contact->update([
            'address' => $orderDataService->getContactAddress(),
        ]);
    }

    public function getSubTotal(bool $withCalculate = false): float
    {
        if ($withCalculate === false) {
            $order = $this->getOrder();
            if ($order) {
                return $order->sub_total ?? 0;
            }
        }
        return $this->getCartService()->getSubTotal();
    }

    public function getDiscount(bool $withCalculate = false): float
    {
        if ($withCalculate === false) {
            $order = $this->getOrder();
            if ($order) {
                return $order->discount ?? 0;
            }
        }
        return $this->getCartService()->getDiscount();
    }

    public function getDelivery(bool $withCalculate = false): float
    {
        if ($withCalculate === false) {
            $order = $this->getOrder();
            if ($order) {
                return $order->delivery ?? 0;
            }
        }
        return $this->getShippingService()?->getCost() ?? 0;
    }

    public function getTotal(bool $withCalculate = false): float
    {
        if ($withCalculate === false) {
            $order = $this->getOrder();
            if ($order) {
                return $order->total ?? 0;
            }
        }
        return $this->getCartService()->getTotal() + $this->getDelivery($withCalculate);
    }

    public function canEdit(): bool
    {
        return $this->getPaymentStatusService()->isPaid() === false;
    }

    public function getValidShippings(): array
    {
        $allShippingsService = new AllShippingsService($this);
        $validShippings = [];
        foreach ($allShippingsService->getShippings() as $shipping) {
            $shippingService = $allShippingsService->getShippingServiceByCode($shipping->code);
            if ($shippingService === null || $shippingService->isValid() === false) {
                continue;
            }
            $validShippings[] = $shipping;
        }
        return $validShippings;
    }

    public function getValidPayments(): array
    {
        $allPaymentsService = new AllPaymentsService($this);
        $validPayments = [];
        foreach ($allPaymentsService->getPayments() as $payment) {
            $paymentService = $allPaymentsService->getPaymentServiceByCode($payment->code);
            if ($paymentService === null || $paymentService->isValid() === false) {
                continue;
            }
            $validPayments[] = $payment;
        }
        return $validPayments;
    }

    public function getUserOrders(): Collection
    {
        return Order::query()->where('user_id', auth()->user()->id)->orderBy('id', 'desc')->get();
    }
}
