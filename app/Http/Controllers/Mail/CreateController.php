<?php

namespace App\Http\Controllers\Mail;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionType;
use Illuminate\View\View;

class CreateController extends Controller
{
    public function __invoke(): View
    {
        $subscriptionTypes = SubscriptionType::all();
        return view('mail.create', compact('subscriptionTypes'));
    }
}
