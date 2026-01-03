<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\RedirectResponse;

class ContactController extends Controller
{
    /**
     * Handle contact form submission and send email.
     */
    public function send(ContactRequest $request): RedirectResponse
    {
        $data = $request->only(['name', 'email', 'message']);

        // Send email to site owner
        Mail::to('josephettoh78@gmail.com')->send(new ContactMail($data));

        return redirect()->route('contact')->with('status', 'Votre message a bien été envoyé. Nous vous répondrons rapidement.');
    }
}
