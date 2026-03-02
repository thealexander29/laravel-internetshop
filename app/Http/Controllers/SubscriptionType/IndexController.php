<?php

namespace App\Http\Controllers\SubscriptionType;

use App\Http\Controllers\Controller;
use App\Http\Requests\EntityFilterRequest;
use App\Models\SubscriptionType;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(EntityFilterRequest $request): View|RedirectResponse
    {
        $data = SubscriptionType::getData($request);
        if (SubscriptionType::isValidData($data) === false) {
            return redirect()->route('subscription_type.index');
        }
        $subscriptionTypes = SubscriptionType::getByData($data);
        return view('subscription_type.index', compact('data', 'subscriptionTypes'));
    }
}
