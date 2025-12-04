<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AccountVerificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $username;
    public string $url;

    public function __construct(string $username, string $url)
    {
        $this->username = $username;
        $this->url = $url;
    }

    public function build(): self
    {
        return $this->subject('Ative sua conta - '.config('app.name'))
            ->view('emails.account_verification');
    }
}

