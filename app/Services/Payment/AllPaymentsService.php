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
    private const REDIS_KEY = 'payment';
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

    private function getShowCacheKey(int $id): string
    {
        return self::REDIS_KEY . ":show:{$id}";
    }

    protected function refreshIndex(): void
    {
        Cache::forget($this->getIndexCacheKey());
    }

    protected function refreshShow(Payment $payment): void
    {
        $this->refreshShowById($payment->id);
    }

    private function refreshShowById(int $id): void
    {
        Cache::forget($this->getShowCacheKey($id));
    }

    public function storePayment(array $data): Payment|false
    {
        try {
            DB::beginTransaction();
            $payment = Payment::query()->create($data);
            if (empty($payment)) {
                throw new Exception('Не удалось выполнить store');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $this->refreshIndex();
        $this->refreshShowById($payment->id);
        return $payment;
    }

    public function updatePayment(Payment $payment, array $data): bool
    {
        try {
            DB::beginTransaction();
            if ($payment->update($data) === false) {
                throw new Exception('Не удалось выполнить update');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $this->refreshIndex();
        $this->refreshShowById($payment->id);
        return true;
    }

    public function deletePayment(Payment $payment): bool
    {
        $idBefore = $payment->id;
        try {
            DB::beginTransaction();
            if ($payment->delete() === false) {
                throw new Exception('Не удалось выполнить delete');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $this->refreshIndex();
        $this->refreshShowById($idBefore);
        return true;
    }

    public function getPayments(): Collection
    {
        return Cache::remember($this->getIndexCacheKey(), $this->getDefaultTtl(), function () {
            return Payment::all();
        });
    }

    public function getPaymentById(int $id): ?Payment
    {
        return Cache::remember(
            $this->getShowCacheKey($id),
            $this->getDefaultTtl(),
            function () use ($id) {
                return $this->loadPaymentById($id);
            }
        );
    }

    private function loadPaymentById(int $id): ?Payment
    {
        return Payment::query()->find($id);
    }
}
