<?php

namespace App\Services\Subscription;

use App\Models\Subscription;
use App\Services\BaseService;
use App\Services\SubscriptionType\SubscriptionTypeService;
use Exception;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class SubscriptionService extends BaseService implements SubscriptionServiceInterface
{
    private array $config = [];
    private ?Subscription $subscription = null;

    public function __construct(?Subscription $subscription = null, ?string $code = null)
    {
        if ($subscription === null && $code !== null) {
            $subscription = $this->getSubscriptionByCode($code);
        }
        if ($subscription) {
            $this->setSubscription($subscription);
        }
    }

    private function getSubscriptionByCode(string $code): ?Subscription
    {
        return Subscription::query()->where('code', $code)->first();
    }

    public function getSubscription(): ?Subscription
    {
        return $this->subscription;
    }

    private function setSubscription(Subscription $subscription): void
    {
        $this->subscription = $subscription;
    }

    /**
     * @throws Exception
     */
    private function prepareDataForStoreSubscription(array $data): array
    {
        $typeCode = $data['type'] ?? null;
        if (empty($typeCode)) {
            throw new Exception('Не указан тип подписки');
        }
        $subscriptionTypeId = $this->getSubscriptionTypeIdByTypeCode($typeCode);
        if (empty($subscriptionTypeId)) {
            throw new Exception('Неверный тип подписки');
        }
        unset($data['type']);
        return array_merge($data, [
            'subscription_type_id' => $subscriptionTypeId,
        ]);
    }

    public function storeSubscription(array $data): Subscription|false
    {
        try {
            DB::beginTransaction();
            $data = $this->prepareDataForStoreSubscription($data);
            $subscription = Subscription::query()->firstOrCreate($data, array_merge($data, [
                'code' => $this->makeCode($data),
            ]));
            if (empty($subscription)) {
                throw new Exception('Не удалось выполнить store');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        return $subscription;
    }

    private function getSubscriptionTypeIdByTypeCode(string $typeCode): ?int
    {
        $subscriptionTypeService = new SubscriptionTypeService();
        return $subscriptionTypeService->getSubscriptionTypeByCode($typeCode)?->id;
    }

    private function makeCode(array $data): string
    {
        return Crypt::encryptString($data['email'] . '|' . $data['subscription_type_id']);
    }

    public function deleteSubscription(): bool
    {
        $subscription = $this->getSubscription();
        try {
            DB::beginTransaction();
            if ($subscription->delete() === false) {
                throw new Exception('Не удалось выполнить delete');
            }
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        return true;
    }
}
