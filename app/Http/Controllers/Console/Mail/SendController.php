<?php

namespace App\Http\Controllers\Console\Mail;

use App\Http\Controllers\Controller;
use App\Services\Mail\MailService;

class SendController extends Controller
{
    public function __invoke(): void
    {
        $mailService = new MailService();
        $mailService->sendMails();
    }
}
