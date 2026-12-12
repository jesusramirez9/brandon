<?php

namespace App\Mail;

use App\Models\BookingRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NuevaSolicitud extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public BookingRequest $booking) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Nueva solicitud: {$this->booking->event_type} – {$this->booking->name}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.nueva-solicitud',
            with: [
                'booking' => $this->booking,
                'whatsappUrl' => $this->booking->whatsappUrl("Hola {$this->booking->name}, te escribimos de parte de Brandon Moreno por tu solicitud."),
            ],
        );
    }
}
