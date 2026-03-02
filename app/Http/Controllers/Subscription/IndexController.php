<?php

namespace App\Http\Controllers\Subscription;

use App\Http\Controllers\Controller;
use App\Http\Requests\Subscription\FilterRequest;
use App\Models\Subscription;
use App\Models\SubscriptionType;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(FilterRequest $request): View|RedirectResponse
    {
        $data = Subscription::getData($request);
        if (Subscription::isValidData($data) === false) {
            return redirect()->route('subscription.index');
        }
        $subscriptions = Subscription::getByData($data, true);
        $subscriptionTypes = SubscriptionType::all();
        return view('subscription.index', compact('data', 'subscriptions', 'subscriptionTypes'));
    }
}
