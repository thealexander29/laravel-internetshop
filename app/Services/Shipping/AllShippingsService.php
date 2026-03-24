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
    private const REDIS_KEY = 'shipping';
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

    private function getShowCacheKey(int $id): string
    {
        return self::REDIS_KEY . ":show:{$id}";
    }

    protected function refreshIndex(): void
    {
        Cache::forget($this->getIndexCacheKey());
    }

    protected function refreshShow(Shipping $shipping): void
    {
        $this->refreshShowById($shipping->id);
    }

    private function refreshShowById(int $id): void
    {
        Cache::forget($this->getShowCacheKey($id));
    }

    public function storeShipping(array $data): Shipping|false
    {
        try {
            DB::beginTransaction();
            $shipping = Shipping::query()->create($data);
            if (empty($shipping)) {
                throw new Exception('Не удалось выполнить store');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $this->refreshIndex();
        $this->refreshShowById($shipping->id);
        return $shipping;
    }

    public function updateShipping(Shipping $shipping, array $data): bool
    {
        try {
            DB::beginTransaction();
            if ($shipping->update($data) === false) {
                throw new Exception('Не удалось выполнить update');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $this->refreshIndex();
        $this->refreshShowById($shipping->id);
        return true;
    }

    public function deleteShipping(Shipping $shipping): bool
    {
        $idBefore = $shipping->id;
        try {
            DB::beginTransaction();
            if ($shipping->delete() === false) {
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

    public function getShippings(): Collection
    {
        return Cache::remember($this->getIndexCacheKey(), $this->getDefaultTtl(), function () {
            return Shipping::all();
        });
    }

    public function getShippingById(int $id): ?Shipping
    {
        return Cache::remember(
            $this->getShowCacheKey($id),
            $this->getDefaultTtl(),
            function () use ($id) {
                return $this->loadShippingById($id);
            }
        );
    }

    private function loadShippingById(int $id): ?Shipping
    {
        return Shipping::query()->find($id);
    }
}
