<?php

namespace App\Models;

use App\Models\Traits\WithFilterData;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Color extends Model
{
    use HasFactory;
    use WithFilterData;

    private const ENTITY_NAME = 'color';
    private const AVAILABLE_SORTS = [
        'id',
        'title',
        'rgb_value',
        'created_at',
        'updated_at',
    ];
    protected $table = 'colors';
    protected $guarded = false;

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'color_products', 'color_id', 'product_id');
    }
}
