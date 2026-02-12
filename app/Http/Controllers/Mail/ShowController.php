<?php

namespace App\Http\Controllers\Mail;

use App\Http\Controllers\Controller;
use App\Models\Mail;
use Illuminate\View\View;

class ShowController extends Controller
{
    public function __invoke(Mail $mail): View
    {
        return view('mail.show', compact('mail'));
    }
}
