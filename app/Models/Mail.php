<?php

namespace App\Models;

use App\Http\Filters\MailFilter;
use App\Models\Traits\WithFilterData;
use App\Services\Subscription\SubscriptionService;
use Illuminate\Database\Eloquent\Model;

class Mail extends Model
{
    use WithFilterData;

    protected $table = 'mails';
    protected $guarded = false;

    public static function getFilter(array $data): MailFilter
    {
        return app()->make(MailFilter::class, ['queryParams' => array_filter($data)]);
    }

    public static function getTypes(): array
    {
        $service = new SubscriptionService();
        return $service->getSubscriptionTypes();
    }

    public function getTypeTitleAttribute(): ?string
    {
        return self::getTypes()[$this->type] ?? null;
    }
}
