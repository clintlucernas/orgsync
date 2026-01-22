<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\OrganizationApplication;

class RevisionRequested extends Mailable
{
    use Queueable, SerializesModels;

    public $application;
    public $cdComments;
    public $internalNotes;

    public function __construct(OrganizationApplication $application, $cdComments = '', $internalNotes = '')
    {
        $this->application = $application;
        $this->cdComments = $cdComments;
        $this->internalNotes = $internalNotes;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Action Required: Revision Requested for ' . ($this->application->organization_name ?? 'Your Organization')
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.cd-revision-requested',
            with: [
                'organization' => $this->application,
                'cdComments' => $this->cdComments,
                'internalNotes' => $this->internalNotes
            ]
        );
    }
}
