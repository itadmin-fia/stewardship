<?php

namespace App\Mail;

use Illuminate\Support\Facades\URL;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MenuNotification extends Mailable
{
    use Queueable, SerializesModels;
    public $unsubscribe_link;
    /**
     * Create a new message instance.
     */
    public function __construct(public Menu $menu, public User $user, $notification_id)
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
        return new Envelope(
            subject: 'Menu Notification',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'mail.menu.notification',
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
