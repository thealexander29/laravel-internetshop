<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Collection;

class Order extends Model
{
    protected $table = 'orders';
    protected $guarded = false;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getOrderProducts(): Collection
    {
        return OrderProduct::where('order_id', $this->id)->get();
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'order_products', 'order_id', 'product_id');
    }

    public function contact(): BelongsTo
    {
        return $this->belongsTo(OrderContact::class);
    }
}
