<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Reservation;

class ReservationCreated extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Reservation $reservation){}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Nouvelle réservation AutoDrive',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.reservation_created',
            with: ['reservation' => $this->reservation],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
