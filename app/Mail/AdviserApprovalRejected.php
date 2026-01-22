<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdviserApprovalRejected extends Mailable
{
    use Queueable, SerializesModels;

    public $presidentName;
    public $organizationName;
    public $adviserName;
    public $rejectionReason;

    /**
     * Create a new message instance.
     */
    public function __construct($presidentName, $organizationName, $adviserName, $rejectionReason)
    {
        $this->presidentName = $presidentName;
        $this->organizationName = $organizationName;
        $this->adviserName = $adviserName;
        $this->rejectionReason = $rejectionReason;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Adviser Approval Status - ' . $this->organizationName)
                    ->view('emails.adviser-approval-rejected')
                    ->with([
                        'presidentName' => $this->presidentName,
                        'organizationName' => $this->organizationName,
                        'adviserName' => $this->adviserName,
                        'rejectionReason' => $this->rejectionReason,
                        'supportEmail' => 'sas@ctu.edu.ph',
                        'systemUrl' => url('/')
                    ]);
    }
}
