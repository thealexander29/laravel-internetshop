<?php

namespace App\Services\Subscription;

use App\Models\Subscription;
use App\Services\BaseService;
use Exception;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;

class SubscriptionService extends BaseService implements SubscriptionServiceInterface
{
    private const CONFIG_NAME = 'subscription';
    private array $config = [];
    private ?Subscription $subscription = null;

    public function __construct(?Subscription $subscription = null, ?string $code = null)
    {
        $this->initConfig();
        if ($subscription === null && $code !== null) {
            $subscription = $this->getSubscriptionByCode($code);
        }
        if ($subscription) {
            $this->setSubscription($subscription);
        }
    }

    private function initConfig(): void
    {
        $this->config = Config::get(self::CONFIG_NAME) ?? [];
    }

    private function getConfig(): array
    {
        if (empty($this->config)) {
            $this->initConfig();
        }
        return $this->config;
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

    public function storeSubscription(array $data): Subscription|false
    {
        try {
            DB::beginTransaction();
            $subscription = Subscription::query()->firstOrCreate($data, array_merge($data, [
                'type' => $data['type'],
                'code' => $this->makeCode($data),
            ]));
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        return $subscription;
    }

    private function makeCode(array $data): string
    {
        return Crypt::encryptString($data['email'] . '|' . $data['type']);
    }

    public function deleteSubscription(): bool
    {
        $subscription = $this->getSubscription();
        try {
            DB::beginTransaction();
            $result = $subscription->delete();
            DB::commit();
        } catch (Exception $exception) {
            DB::rollBack();
            return false;
        }
        return $result;
    }

    public function getSubscriptionTypes(): array
    {
        return $this->getConfig()['types'] ?? [];
    }
}
