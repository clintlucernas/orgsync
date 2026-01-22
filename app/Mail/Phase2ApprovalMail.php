<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;
use App\Models\OrganizationApplication;

class Phase2ApprovalMail extends Mailable
{
    use Queueable, SerializesModels;

    public $application;
    public $organizationEmail;

    /**
     * Create a new message instance.
     */
    public function __construct(
        OrganizationApplication $application, 
        ?string $organizationEmail = null
    ) {
        $this->application = $application;
        $this->organizationEmail = $organizationEmail ?? $application->organization_email ?? $application->email_address ?? 'organization@example.com';
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Official Accredited Organization - Certificate of Accreditation',
            from: config('mail.from.address', 'sao@ctu.edu.ph'),
            replyTo: 'sao@ctu.edu.ph',
            to: [$this->organizationEmail]
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.phase2-approval',
            with: [
                'organizationName' => $this->application->organization_name,
                'abbreviation' => $this->application->abbreviation,
                'organizationEmail' => $this->organizationEmail,
                'presidentName' => $this->application->president_name,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        // Attach the Certificate of Accreditation (COA) from the public graphics folder
        $coaPath = public_path('graphics/COA_Template.pdf');

        if (file_exists($coaPath)) {
            return [
                Attachment::fromPath($coaPath)->as('Certificate_of_Accreditation.pdf')
            ];
        }

        return [];
    }
}