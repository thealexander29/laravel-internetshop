<?php

namespace App\Http\Controllers\Subscription;

use App\Http\Controllers\Controller;
use App\Http\Requests\Entity\FilterRequest;
use App\Models\Subscription;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(FilterRequest $request): View
    {
        $data = Subscription::getData($request);
        $subscriptions = Subscription::getByData($data);
        return view('subscription.index', compact('data', 'subscriptions'));
    }
}
