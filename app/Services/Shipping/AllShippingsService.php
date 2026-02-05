<?php

namespace App\Services\Shipping;

use App\Models\Shipping;
use App\Services\BaseService;
use App\Services\Order\OrderService;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class AllShippingsService extends BaseService implements AllShippingsServiceInterface
{
    const REDIS_KEY = 'shippings';
    private array $shippingServices;

    public function __construct(?OrderService $orderService = null)
    {
        if ($orderService) {
            $this->initShippings($orderService);
        }
    }

    private function initShippings(OrderService $orderService): void
    {
        $this->shippingServices = [
            'pickup'  => new PickupShippingService($orderService),
            'courier' => new CourierShippingService($orderService),
            'click'   => new ClickShippingService($orderService),
        ];
    }

    public function getShippingServices(): array
    {
        return $this->shippingServices;
    }

    public function getShippingServiceByCode(string $code): ?AbstractShippingService
    {
        return $this->shippingServices[$code] ?? null;
    }

    private function getIndexCacheKey(): string
    {
        return self::REDIS_KEY . ":index";
    }

    protected function refreshIndex(): void
    {
        Cache::forget($this->getIndexCacheKey());
    }

    public function storeShipping(array $data): Shipping|false
    {
        try {
            DB::beginTransaction();
            $shipping = Shipping::query()->create($data);
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $this->refreshIndex();
        return $shipping;
    }

    public function updateShipping(Shipping $shipping, array $data): Shipping
    {
        try {
            DB::beginTransaction();
            $shipping->update($data);
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return $shipping;
        }
        $this->refreshIndex();
        return $shipping;
    }

    public function deleteShipping(Shipping $shipping): bool
    {
        try {
            DB::beginTransaction();
            $shipping->delete();
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $this->refreshIndex();
        return true;
    }

    public function getShippings(): Collection
    {
        return Cache::remember($this->getIndexCacheKey(), $this->getDefaultTtl(), function () {
            return Shipping::all();
        });
    }
}
