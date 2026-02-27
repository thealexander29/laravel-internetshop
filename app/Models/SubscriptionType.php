<?php

namespace App\Models;

use App\Models\Traits\WithFilterData;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SubscriptionType extends Model
{
    use WithFilterData;

    const ENTITY_NAME = 'subscription_type';
    protected $table = 'subscription_types';
    protected $guarded = false;

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function mails(): HasMany
    {
        return $this->hasMany(Mail::class);
    }
}
