<?php

namespace App\Mail;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class TicketMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Registration $registration,
        public Event $event
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Registrasi Berhasil: ' . $this->event->title,
        );
    }

    public function content(): Content
    {
        // Gunakan format svg (tidak butuh ekstensi GD)
        $qrImage = base64_encode(QrCode::format('svg')->size(300)->generate($this->registration->qr_token));

        return new Content(
            view: 'emails.ticket',
            with: [
                'registration' => $this->registration,
                'event' => $this->event,
                'qrImage' => $qrImage,
            ],
        );
    }
}
