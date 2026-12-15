<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactReplyMail extends Mailable
{
    use Queueable, SerializesModels;

    public $replyMessage;
    public $name;

    public function __construct($replyMessage, $name)
    {
        $this->replyMessage = $replyMessage;
        $this->name = $name;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Balasan dari CoffeeSpace'
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-reply'
        );
    }
}