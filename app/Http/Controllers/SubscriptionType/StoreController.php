<?php

namespace App\Http\Controllers\SubscriptionType;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubscriptionType\StoreRequest;
use App\Services\SubscriptionType\SubscriptionTypeService;
use Illuminate\Http\RedirectResponse;

class StoreController extends Controller
{
    public function __invoke(StoreRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $allSubscriptionTypesService = new SubscriptionTypeService();
        $allSubscriptionTypesService->storeSubscriptionType($data);
        return redirect()->route('subscription_type.index');
    }
}
