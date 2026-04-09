<?php

namespace App\Models;

use App\Models\Traits\WithFilterData;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    use HasFactory;
    use WithFilterData;

    private const ENTITY_NAME = 'tag';
    private const AVAILABLE_SORTS = [
        'id',
        'title',
        'created_at',
        'updated_at',
    ];
    protected $table = 'tags';
    protected $guarded = false;

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'product_tags', 'tag_id', 'product_id');
    }
}
