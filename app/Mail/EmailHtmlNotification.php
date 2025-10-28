<?php

namespace App\Mail;

use Illuminate\Support\Facades\URL;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EmailHtmlNotification extends Mailable
{
    use Queueable, SerializesModels;
    public $unsubscribe_link;

    /**
     * Create a new message instance.
     */
    public function __construct(public Notification $notification, public User $user, $notification_id)
    {
        $this->unsubscribe_link =  URL::signedRoute('unsubscribe', [
            'notification' => $notification_id,
            'user' => $user->id
        ]);
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $isProd = app()->environment('production');
        return new Envelope(
            to: ($isProd ? $this->user->email : 'it.admin@fia.edu.ph'),
            cc: ($isProd ? $this->notification->cc : ''),
            bcc: ($isProd ? $this->notification->bcc : ''),
            subject: $this->notification->subject,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: ($this->notification->markdown == '' ? 'mail.html_notification' : $this->notification->markdown),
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
