<?php

namespace App\Mail;

use App\Models\CateringCompany;
use Illuminate\Support\Facades\URL;
use App\Models\Menu;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CatererMenuNotification extends Mailable
{
    use Queueable, SerializesModels;
    public $starts_at;
    public $ends_at;
    /**
     * Create a new message instance.
     */
    public function __construct(public $menu, public CateringCompany $caterer, public $selectedMenuItems, $starts_at, $ends_at)
    {
        $this->starts_at = Carbon::parse($starts_at);
        $this->ends_at = Carbon::parse($ends_at);
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'HOTLUNCH ORDER FOR ' . $this->starts_at->format('F d') . ' - ' .  $this->ends_at->subDay()->format('F d Y'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            markdown: 'mail.menu.caterer_notification',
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
