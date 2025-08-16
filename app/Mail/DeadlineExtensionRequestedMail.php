<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DeadlineExtensionRequestedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $task;
    public $newDeadline;
    public $reason;

    /**
     * Create a new message instance.
     */
    public function __construct($task, $newDeadline, $reason)
    {
        $this->task = $task;
        $this->newDeadline = $newDeadline;
        $this->reason = $reason;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Deadline Extension Requested for Task: ' . $this->task->title,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'email.deadline-extension-requested',
            with: [
                'task' => $this->task,
                'newDeadline' => $this->newDeadline,
                'reason' => $this->reason,
            ]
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
