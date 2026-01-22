<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdviserAccountCreated extends Mailable
{
    use Queueable, SerializesModels;

    public $adviserName;
    public $username;
    public $temporaryPassword;
    public $organizationName;
    public $organizationAbbreviation;

    /**
     * Create a new message instance.
     */
    public function __construct($adviserName, $username, $temporaryPassword, $organizationName, $organizationAbbreviation)
    {
        $this->adviserName = $adviserName;
        $this->username = $username;
        $this->temporaryPassword = $temporaryPassword;
        $this->organizationName = $organizationName;
        $this->organizationAbbreviation = $organizationAbbreviation;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Your OrgSync+ Adviser Account Has Been Created')
                    ->view('emails.adviser-account-created')
                    ->with([
                        'adviserName' => $this->adviserName,
                        'username' => $this->username,
                        'temporaryPassword' => $this->temporaryPassword,
                        'organizationName' => $this->organizationName,
                        'organizationAbbreviation' => $this->organizationAbbreviation,
                        'loginUrl' => url('/login'),
                        'systemUrl' => url('/')
                    ]);
    }
}
