<?php

namespace App\Http\Controllers\Mail;

use App\Http\Controllers\Controller;
use App\Models\Mail;
use Illuminate\View\View;

class EditController extends Controller
{
    public function __invoke(Mail $mail): View
    {
        return view('mail.edit', compact('mail'));
    }
}
