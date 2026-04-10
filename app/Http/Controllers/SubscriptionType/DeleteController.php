<?php

namespace App\Http\Controllers\SubscriptionType;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionType;
use App\Services\SubscriptionType\SubscriptionTypeService;
use Illuminate\Http\RedirectResponse;

class DeleteController extends Controller
{
    public function __invoke(SubscriptionType $subscriptionType): RedirectResponse
    {
        $allSubscriptionTypesService = new SubscriptionTypeService($subscriptionType);
        $allSubscriptionTypesService->deleteSubscriptionType();
        return redirect()->route('subscription_type.index');
    }
}
