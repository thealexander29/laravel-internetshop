<?php

namespace App\Services\Payment;

use App\Models\Payment;
use App\Services\BaseService;
use App\Services\Order\OrderService;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class AllPaymentsService extends BaseService implements AllPaymentsServiceInterface
{
    const REDIS_KEY = 'payments';
    private array $paymentServices;

    public function __construct(?OrderService $orderService = null)
    {
        if ($orderService) {
            $this->initPayments($orderService);
        }
    }

    private function initPayments(OrderService $orderService): void
    {
        $this->paymentServices = [
            'cod'     => new CashOnDeliveryPaymentService($orderService),
            'balance' => new BalancePaymentService($orderService),
        ];
    }

    public function getPaymentServices(): array
    {
        return $this->paymentServices;
    }

    public function getPaymentServiceByCode(string $code): ?AbstractPaymentService
    {
        return $this->paymentServices[$code] ?? null;
    }

    private function getIndexCacheKey(): string
    {
        return self::REDIS_KEY . ":index";
    }

    protected function refreshIndex(): void
    {
        Cache::forget($this->getIndexCacheKey());
    }

    public function storePayment(array $data): Payment|false
    {
        try {
            DB::beginTransaction();
            $payment = Payment::query()->create($data);
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $this->refreshIndex();
        return $payment;
    }

    public function updatePayment(Payment $payment, array $data): Payment
    {
        try {
            DB::beginTransaction();
            $payment->update($data);
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return $payment;
        }
        $this->refreshIndex();
        return $payment;
    }

    public function deletePayment(Payment $payment): bool
    {
        try {
            DB::beginTransaction();
            $payment->delete();
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $this->refreshIndex();
        return true;
    }

    public function getPayments(): Collection
    {
        return Cache::remember($this->getIndexCacheKey(), $this->getDefaultTtl(), function () {
            return Payment::all();
        });
    }
}
