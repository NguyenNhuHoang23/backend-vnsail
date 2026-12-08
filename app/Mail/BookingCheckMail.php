<?php

namespace App\Mail;

use App\Models\Booking;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookingCheckMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Booking $booking,
        public string $audience = 'customer',
    ) {
    }

    public function envelope(): Envelope
    {
        $tourName = $this->booking->tour_name ?: 'VNSAILS cruise';
        $subject = $this->audience === 'admin'
            ? "[Check tour] {$this->booking->name} — {$tourName}"
            : "We received your check tour request — {$tourName}";

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.booking-check',
            with: [
                'booking' => $this->booking,
                'audience' => $this->audience,
                'isAdmin' => $this->audience === 'admin',
            ],
        );
    }
}
