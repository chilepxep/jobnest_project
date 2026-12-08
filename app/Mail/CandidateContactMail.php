<?php

namespace App\Mail;

use App\Services\CandidateContact\DTO\ContactEmailDTO;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class CandidateContactMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public int $tries = 3;
    public array $backoff = [10, 60, 180];

    public function __construct(
        public readonly ContactEmailDTO $dto
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->dto->replyToEmail, $this->dto->replyToName)],
            subject: $this->dto->subject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.employer.candidate-contact',
            with: ['dto' => $this->dto],
        );
    }

    /** @return array<int, Attachment> */
    public function attachments(): array
    {
        $items = [];
        foreach ($this->dto->attachments as $file) {
            $attachment = Attachment::fromStorageDisk($file['disk'], $file['path'])
                ->as($file['name']);

            if (!empty($file['mime'])) {
                $attachment->withMime($file['mime']);
            }
            $items[] = $attachment;
        }

        return $items;
    }
}