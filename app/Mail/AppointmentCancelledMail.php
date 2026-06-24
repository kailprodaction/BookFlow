<?php

namespace App\Mail;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AppointmentCancelledMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public function __construct(public Appointment $appointment)
    {
        $this->appointment->loadMissing(['service', 'specialist.user']);
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Your appointment has been cancelled');
    }

    public function content(): Content
    {
        return new Content(markdown: 'mail.appointments.cancelled');
    }
}
