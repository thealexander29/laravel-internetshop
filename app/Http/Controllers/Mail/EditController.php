<?php

namespace App\Http\Controllers\Mail;

use App\Http\Controllers\Controller;
use App\Models\Mail;
use App\Models\SubscriptionType;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EditController extends Controller
{
    public function __invoke(Mail $mail): RedirectResponse|View
    {
        if ($mail->getService()->canEdit() === false) {
            return redirect()->route('mail.show', compact('mail'));
        }
        $subscriptionTypes = SubscriptionType::all();
        return view('mail.edit', compact('mail', 'subscriptionTypes'));
    }
}
