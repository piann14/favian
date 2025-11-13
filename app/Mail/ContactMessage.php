<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactMessage extends Mailable
{
    use Queueable, SerializesModels;

    public string $name;
    public string $email;
    public string $subjectLine;
    public string $bodyText;

    public function __construct(string $name, string $email, string $subject, string $body)
    {
        $this->name = $name;
        $this->email = $email;
        $this->subjectLine = $subject;
        $this->bodyText = $body;
    }

    public function build(): self
    {
        return $this->subject('[Portfolio] '.$this->subjectLine)
            ->replyTo($this->email, $this->name)
            ->view('emails.contact');
    }
}
