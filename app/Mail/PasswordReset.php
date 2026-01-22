<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PasswordReset extends Mailable
{
    use Queueable, SerializesModels;

    public $username;
    public $temporaryPassword;

    /**
     * Create a new message instance.
     */
    public function __construct($username, $temporaryPassword)
    {
        $this->username = $username;
        $this->temporaryPassword = $temporaryPassword;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Your OrgSync+ Password Has Been Reset')
                    ->view('emails.password-reset')
                    ->with([
                        'username' => $this->username,
                        'temporaryPassword' => $this->temporaryPassword,
                        'loginUrl' => url('/login'),
                        'systemUrl' => url('/')
                    ]);
    }
}
