<?php

namespace App\Services\SubscriptionType;

use App\Models\Subscription;
use App\Models\SubscriptionType;
use App\Services\BaseService;
use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class SubscriptionTypeService extends BaseService implements SubscriptionTypeServiceInterface
{
    private const REDIS_KEY = 'subscription_type';
    private ?SubscriptionType $subscriptionType = null;

    public function __construct(?SubscriptionType $subscriptionType = null)
    {
        if ($subscriptionType) {
            $this->setSubscriptionType($subscriptionType);
        }
    }

    private function getSubscriptionType(): ?SubscriptionType
    {
        return $this->subscriptionType;
    }

    private function setSubscriptionType(SubscriptionType $subscriptionType): void
    {
        $this->subscriptionType = $subscriptionType;
    }

    private function getIndexCacheKey(): string
    {
        return self::REDIS_KEY . ":index";
    }

    private function getShowByIdCacheKey(int $id): string
    {
        return self::REDIS_KEY . ":show_by_id:{$id}";
    }

    private function getShowByCodeCacheKey(string $code): string
    {
        return self::REDIS_KEY . ":show_by_code:{$code}";
    }

    protected function refreshIndex(): void
    {
        Cache::forget($this->getIndexCacheKey());
    }

    protected function refreshShow(SubscriptionType $subscriptionType): void
    {
        $this->refreshShowById($subscriptionType->id);
        $this->refreshShowByCode($subscriptionType->code);
    }

    private function refreshShowById(int $id): void
    {
        Cache::forget($this->getShowByIdCacheKey($id));
    }

    private function refreshShowByCode(string $code): void
    {
        Cache::forget($this->getShowByCodeCacheKey($code));
    }

    public function storeSubscriptionType(array $data): SubscriptionType|false
    {
        try {
            DB::beginTransaction();
            $subscriptionType = SubscriptionType::query()->create($data);
            if (empty($subscriptionType)) {
                throw new Exception('Не удалось выполнить store');
            }
            $this->setSubscriptionType($subscriptionType);
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $this->refreshIndex();
        $this->refreshShowById($subscriptionType->id);
        $this->refreshShowByCode($subscriptionType->code);
        return $subscriptionType;
    }

    public function updateSubscriptionType(array $data): bool
    {
        $subscriptionType = $this->getSubscriptionType();
        $codeBefore = $subscriptionType->code;
        try {
            DB::beginTransaction();
            if ($subscriptionType->update($data) === false) {
                throw new Exception('Не удалось выполнить update');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $this->refreshIndex();
        $this->refreshShowById($subscriptionType->id);
        $this->refreshShowByCode($codeBefore);
        $subscriptionType = $subscriptionType->fresh();
        $this->refreshShowByCode($subscriptionType->code);
        return true;
    }

    public function deleteSubscriptionType(): bool
    {
        $subscriptionType = $this->getSubscriptionType();
        $idBefore = $subscriptionType->id;
        $codeBefore = $subscriptionType->code;
        try {
            DB::beginTransaction();
            if ($subscriptionType->delete() === false) {
                throw new Exception('Не удалось выполнить delete');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        $this->refreshIndex();
        $this->refreshShowById($idBefore);
        $this->refreshShowByCode($codeBefore);
        return true;
    }

    public function getSubscriptionTypes(): Collection
    {
        return Cache::remember($this->getIndexCacheKey(), $this->getDefaultTtl(), function () {
            return SubscriptionType::all();
        });
    }

    public function getSubscriptionTypeById(int $id): ?SubscriptionType
    {
        return Cache::remember(
            $this->getShowByIdCacheKey($id),
            $this->getDefaultTtl(),
            function () use ($id) {
                return $this->loadSubscriptionTypeById($id);
            }
        );
    }

    protected function loadSubscriptionTypeById(int $id): ?SubscriptionType
    {
        return SubscriptionType::query()->find($id);
    }

    public function getSubscriptionTypeByCode(string $code): ?SubscriptionType
    {
        return Cache::remember(
            $this->getShowByCodeCacheKey($code),
            $this->getDefaultTtl(),
            function () use ($code) {
                return $this->loadSubscriptionTypeByCode($code);
            }
        );
    }

    protected function loadSubscriptionTypeByCode(string $code): ?SubscriptionType
    {
        return SubscriptionType::query()->where([
            'code' => $code,
        ])->first();
    }

    public function getSubscriptionTypeBySubscription(Subscription $subscription): ?SubscriptionType
    {
        if (empty($subscription->subscription_type_id)) {
            return null;
        }
        return $this->getSubscriptionTypeById($subscription->subscription_type_id);
    }
}
