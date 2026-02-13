<?php

namespace App\Http\Controllers\Mail;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mail\FilterRequest;
use App\Models\Mail;
use App\Models\SubscriptionType;
use Illuminate\View\View;

class IndexController extends Controller
{
    public function __invoke(FilterRequest $request): View
    {
        $data = Mail::getData($request);
        $mails = Mail::getByData($data, true);
        $subscriptionTypes = SubscriptionType::all();
        return view('mail.index', compact('data', 'mails', 'subscriptionTypes'));
    }
}
