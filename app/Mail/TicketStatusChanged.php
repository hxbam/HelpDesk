<?php

namespace App\Mail;

use App\Models\Ticket;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TicketStatusChanged extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Ticket $ticket, public string $oldStatus, public string $newStatus)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '📊 Statut du ticket modifié : ' . $this->ticket->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.status-changed',
        );
    }
}