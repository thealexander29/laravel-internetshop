<?php

namespace App\Models;

use App\Models\Traits\WithFilterData;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Shipping extends Model
{
    use WithFilterData;

    const ENTITY_NAME = 'shipping';
    protected $table = 'shippings';
    protected $guarded = false;

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
