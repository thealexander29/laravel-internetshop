<?php

namespace App\Models;

use App\Models\Traits\WithFilterData;
use Illuminate\Database\Eloquent\Model;

class Shipping extends Model
{
    use WithFilterData;

    protected $table = 'shippings';
    protected $guarded = false;
}
