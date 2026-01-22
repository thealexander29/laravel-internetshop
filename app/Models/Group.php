<?php

namespace App\Models;

use App\Models\Traits\WithFilterData;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Group extends Model
{
    use WithFilterData;

    protected $table = 'groups';
    protected $guarded = false;

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
