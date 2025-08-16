<?php

namespace App\Mail;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TaskRevisedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $task;
    public $taskrev;

    /**
     * Create a new message instance.
     *
     * @param Task $task
     */
    public function __construct(Task $task,$taskrev)
    {
        $this->task = $task;
        $this->taskrev = $taskrev;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Task Revised Notification: ' . $this->task->title,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'email.revised', // View path for the email content
            with: [
                'task' => $this->task,
                'taskrev'=> $this->taskrev // Passing the task object to the email view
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
