<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\OrganizationApplication;

class Phase1ApprovalMail extends Mailable
{
    use Queueable, SerializesModels;

    public $application;
    public $loginCredentials;
    public $loginUrl;
    public $organizationEmail;

    /**
     * Create a new message instance.
     */
    public function __construct(
        OrganizationApplication $application, 
        array $loginCredentials, 
        string $loginUrl,
        string $organizationEmail = null
    ) {
        $this->application = $application;
        $this->loginCredentials = $loginCredentials;
        $this->loginUrl = $loginUrl;
        $this->organizationEmail = $organizationEmail ?? $application->organization_email ?? $application->email_address ?? 'organization@example.com';
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Phase 1 Approval - OrgSync+ Limited Access Credentials',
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
        // Skip base64 image to prevent email clipping - use embedded image instead
        // Large base64 images (2+ MB) cause email clients to clip content

        return new Content(
            view: 'emails.phase1-approval',
            with: [
                'organizationName' => $this->application->organization_name,
                'abbreviation' => $this->application->abbreviation,
                'organizationEmail' => $this->organizationEmail,
                'presidentName' => $this->application->president_name,
                'username' => $this->loginCredentials['username'],
                'password' => $this->loginCredentials['password'],
                'loginUrl' => $this->loginUrl,
                'approvalDate' => now()->format('F d, Y'),
                'approvalTime' => now()->format('h:i A')
                // Removed base64CoverImage to prevent email clipping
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
        return [];
    }
}
