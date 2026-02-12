<?php

namespace App\Http\Controllers\Mail;

use App\Http\Controllers\Controller;
use App\Models\Mail;
use App\Services\Mail\MailService;
use Illuminate\Http\RedirectResponse;

class DeleteController extends Controller
{
    public function __invoke(Mail $mail): RedirectResponse
    {
        $mailService = new MailService($mail);
        $mailService->deleteMail();
        return redirect()->route('mail.index');
    }
}
