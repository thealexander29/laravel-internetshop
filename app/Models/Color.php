<?php

namespace App\Models;

use App\Models\Traits\WithFilterData;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Color extends Model
{
    use WithFilterData;

    const ENTITY_NAME = 'color';
    protected $table = 'colors';
    protected $guarded = false;

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'color_products', 'color_id', 'product_id');
    }
}
