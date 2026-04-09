<?php

namespace App\Models;

use App\Http\Filters\MailFilter;
use App\Models\Traits\WithFilterData;
use App\Services\Mail\MailService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mail extends Model
{
    use HasFactory;
    use WithFilterData;

    private const ENTITY_NAME = 'mail';
    private const AVAILABLE_SORTS = [
        'id',
        'title',
        'subscription_type_id',
        'send_at',
        'sent_at',
        'created_at',
        'updated_at',
    ];
    protected $table = 'mails';
    protected $guarded = false;
    private ?MailService $mailService = null;

    private function initService(): void
    {
        $this->mailService = new MailService($this);
    }

    public function getService(): MailService
    {
        if ($this->mailService === null) {
            $this->initService();
        }
        return $this->mailService;
    }

    public static function getFilter(array $data): MailFilter
    {
        return app()->make(MailFilter::class, ['queryParams' => array_filter($data)]);
    }

    public function subscriptionType(): BelongsTo
    {
        return $this->belongsTo(SubscriptionType::class);
    }

    public function getCanEditAttribute(): bool
    {
        return $this->getService()->canEdit();
    }
}
