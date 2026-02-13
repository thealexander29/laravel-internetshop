<?php

namespace App\Http\Controllers\SubscriptionType;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubscriptionType\UpdateRequest;
use App\Models\SubscriptionType;
use App\Services\SubscriptionType\SubscriptionTypeService;
use Illuminate\Http\RedirectResponse;

class UpdateController extends Controller
{
    public function __invoke(UpdateRequest $request, SubscriptionType $subscriptionType): RedirectResponse
    {
        $data = $request->validated();
        $allSubscriptionTypesService = new SubscriptionTypeService();
        $allSubscriptionTypesService->updateSubscriptionType($subscriptionType, $data);
        return redirect()->route('subscription_type.show', compact('subscriptionType'));
    }
}
