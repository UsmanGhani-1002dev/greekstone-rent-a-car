<?php

namespace App\Mail;

use App\Models\Booking;
use App\Models\Location;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminBookingApproved extends Mailable
{
    use Queueable, SerializesModels;

    public $booking;
    public $pickupLocation;
    public $returnLocation;

    /**
     * Create a new message instance.
     */
    public function __construct(Booking $booking, Location $pickupLocation, Location $returnLocation)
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
            subject: 'New Booking Approved - Admin Notification',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.booking.admin_notification',
            with: [
                'booking' => $this->booking,
                'pickupLocation' => $this->pickupLocation,
                'returnLocation' => $this->returnLocation,
            ]
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }
}
