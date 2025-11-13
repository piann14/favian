<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMessage;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:100'],
            'email' => ['required','email','max:150'],
            'subject' => ['nullable','string','max:150'],
            'message' => ['required','string','max:5000'],
            'website' => ['nullable','string','max:0'], // honeypot field: bots will fill this
        ]);

        // If honeypot has content, silently accept without sending
        if (!empty($request->input('website'))) {
            return back()->with('status', 'Pesan berhasil dikirim! Terima kasih.');
        }

        $to = config('mail.to.address') ?? env('CONTACT_TO') ?? config('mail.from.address');

        if ($to) {
            Mail::to($to)->send(new ContactMessage(
                name: $data['name'],
                email: $data['email'],
                subject: $data['subject'] ?? '(No Subject)',
                body: $data['message'],
            ));
        }

        return back()->with('status', 'Pesan berhasil dikirim! Terima kasih.');
    }
}
