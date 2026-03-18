<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class BookingConfirmation extends Mailable
{
    use SerializesModels;

    public $booking;
    public $pickupLocation;
    public $returnLocation;

    /**
     * Create a new message instance.
     *
     * @param $booking
     * @param $pickupLocation
     * @param $returnLocation
     */
    public function __construct($booking, $pickupLocation, $returnLocation)
    {
        $this->booking = $booking;
        $this->pickupLocation = $pickupLocation;
        $this->returnLocation = $returnLocation;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Booking Request Received',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.booking-confirmation', // View name where the email content will be formatted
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
