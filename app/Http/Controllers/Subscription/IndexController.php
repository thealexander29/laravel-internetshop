<?php

namespace App\Http\Controllers\Subscription;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(): View
    {
        $subscriptions = Subscription::all();
        return view('subscription.index', compact('subscriptions'));
    }
}
