<?php

namespace App\Models;

use App\Models\Traits\WithFilterData;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payment extends Model
{
    use WithFilterData;

    const ENTITY_NAME = 'payment';
    protected $table = 'payments';
    protected $guarded = false;

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
