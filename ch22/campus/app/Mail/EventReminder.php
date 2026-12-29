<?php

namespace App\Mail;

use App\Models\Event;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EventReminder extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Event $event, public User $student)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Tomorrow: ' . $this->event->title);
    }

    public function content(): Content
    {
        return new Content(text: 'mail.reminder');
    }
}
