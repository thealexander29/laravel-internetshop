<?php

namespace App\Http\Controllers\Mail;

use App\Http\Controllers\Controller;
use App\Models\Mail;
use App\Models\SubscriptionType;
use Illuminate\View\View;

class EditController extends Controller
{
    public function __invoke(Mail $mail): View
    {
        $subscriptionTypes = SubscriptionType::all();
        return view('mail.edit', compact('mail', 'subscriptionTypes'));
    }
}
