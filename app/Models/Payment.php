<?php

namespace App\Models;

use App\Models\Traits\WithFilterData;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use WithFilterData;

    protected $table = 'payments';
    protected $guarded = false;
}
