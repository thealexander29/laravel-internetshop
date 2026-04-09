<?php

namespace App\Models;

use App\Models\Traits\WithFilterData;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SubscriptionType extends Model
{
    use HasFactory;
    use WithFilterData;

    private const ENTITY_NAME = 'subscription_type';
    private const AVAILABLE_SORTS = [
        'id',
        'title',
        'code',
        'created_at',
        'updated_at',
    ];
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
