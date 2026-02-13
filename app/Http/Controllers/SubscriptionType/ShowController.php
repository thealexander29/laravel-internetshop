<?php

namespace App\Http\Controllers\SubscriptionType;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionType;
use Illuminate\View\View;

class ShowController extends Controller
{
    public function __invoke(SubscriptionType $subscriptionType): View
    {
        return view('subscription_type.show', compact('subscriptionType'));
    }
}
