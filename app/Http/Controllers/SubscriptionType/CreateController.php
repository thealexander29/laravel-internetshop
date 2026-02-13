<?php

namespace App\Http\Controllers\SubscriptionType;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class CreateController extends Controller
{
    public function __invoke(): View
    {
        return view('subscription_type.create');
    }
}
