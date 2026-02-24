<?php

namespace App\Http\Controllers\Mail;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mail\UpdateRequest;
use App\Models\Mail;
use App\Services\Mail\MailService;
use Illuminate\Http\RedirectResponse;

class UpdateController extends Controller
{
    public function __invoke(UpdateRequest $request, Mail $mail): RedirectResponse
    {
        $data = $request->validated();
        $mailService = new MailService($mail);
        return $mailService->updateMail($data)
            ? redirect()->route('mail.show', compact('mail'))
            : back()->withErrors($mailService->getErrors());
    }
}
