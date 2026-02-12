<?php

namespace App\Http\Controllers\Mail;

use App\Http\Controllers\Controller;
use App\Http\Requests\Mail\StoreRequest;
use App\Services\Mail\MailService;
use Illuminate\Http\RedirectResponse;

class StoreController extends Controller
{
    public function __invoke(StoreRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $mailService = new MailService();
        $mailService->storeMail($data);
        return redirect()->route('mail.index');
    }
}
