<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CollegeFormSubmission extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @param  array<string, string>  $fields
     */
    public function __construct(public string $formType, public array $fields) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New '.$this->formType.' - Rathinam College of Pharmacy',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'mail.college-form-submission',
        );
    }
}
