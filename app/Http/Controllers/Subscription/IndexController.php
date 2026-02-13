<?php

namespace App\Http\Controllers\Subscription;

use App\Http\Controllers\Controller;
use App\Http\Requests\Subscription\FilterRequest;
use App\Models\Subscription;
use App\Models\SubscriptionType;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(FilterRequest $request): View
    {
        $data = Subscription::getData($request);
        $subscriptions = Subscription::getByData($data, true);
        $subscriptionTypes = SubscriptionType::all();
        return view('subscription.index', compact('data', 'subscriptions', 'subscriptionTypes'));
    }
}
