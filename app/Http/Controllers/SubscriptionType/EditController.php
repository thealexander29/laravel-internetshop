<?php

namespace App\Http\Controllers\SubscriptionType;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionType;
use Illuminate\View\View;

class EditController extends Controller
{
    public function __invoke(SubscriptionType $subscriptionType): View
    {
        return view('subscription_type.edit', compact('subscriptionType'));
    }
}
