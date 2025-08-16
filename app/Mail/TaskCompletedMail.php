<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class TaskCompletedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $task;
    public $completedBy;
    public $role;

    /**
     * Create a new message instance.
     */
    public function __construct($task, $completedBy, $role)
    {
        $this->task = $task;
        $this->completedBy = $completedBy;
        $this->role = $role;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        // Customize the subject based on the role of the person who completed the task
        $subject = "{$this->role} completed task: {$this->task->title}";

        return new Envelope(
            subject: $subject
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'email.task-completed', // Path to your Blade view
            with: [
                'task' => $this->task,
                'completedBy' => $this->completedBy,
                'role' => $this->role,
            ]
        );
    }
}
