<?php

namespace App\Mail;

use App\Models\Event;
use App\Models\OrganizationApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EventSubmittedNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $event;
    public $organization;
    public $recipientRole;

    /**
     * Create a new message instance.
     */
    public function __construct(Event $event, OrganizationApplication $organization, string $recipientRole)
    {
        $this->event = $event;
        $this->organization = $organization;
        $this->recipientRole = $recipientRole;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Event Submitted for Approval - ' . $this->event->event_name,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.event-submitted',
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

