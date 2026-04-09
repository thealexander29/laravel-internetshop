<?php

namespace App\Models;

use App\Models\Traits\WithFilterData;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payment extends Model
{
    use HasFactory;
    use WithFilterData;

    private const ENTITY_NAME = 'payment';
    private const AVAILABLE_SORTS = [
        'id',
        'title',
        'code',
        'created_at',
        'updated_at',
    ];
    protected $table = 'payments';
    protected $guarded = false;

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
