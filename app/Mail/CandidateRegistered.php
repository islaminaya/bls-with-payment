<?php

namespace App\Mail;

use App\Models\Candidate;
use App\Models\Course;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Attachment;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Contracts\Queue\ShouldQueue;

class CandidateRegistered extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public Course $course,
        public Candidate $candidate
    )
    {
        //
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'BLS Registeration Successful',
            cc: [
                new Address('kalawam@inaya.edu.sa', 'Dr. Khalid Alawam'), 
                new Address('halghamdi@inaya.edu.sa', 'Mr. Haitham Alghamdi'), 
            ],
            replyTo: [
                new Address('kalawam@inaya.edu.sa', 'Dr. Khalid Alawam'), 
                new Address('halghamdi@inaya.edu.sa', 'Mr. Haitham Alghamdi'), 
            ]
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'mail.welcome',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [
            // Attachment::fromPath(public_path("storage/{$this->candidate->receipt_path}")),
        ];
    }
}
