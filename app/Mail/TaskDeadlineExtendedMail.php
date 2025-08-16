<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TaskDeadlineExtendedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $task;
    public $oldDeadline;
    public $newDeadline;

    /**
     * Create a new message instance.
     */
    public function __construct($task, $oldDeadline, $newDeadline)
    {
        $this->task = $task;
        $this->oldDeadline = $oldDeadline;
        $this->newDeadline = $newDeadline;
    }

    /**
     * Get the message envelope.
     */
    public function envelope()
    {
        return [
            'subject' => 'Task Deadline Extended: ' . $this->task->title,
        ];
    }

    /**
     * Get the message content definition.
     */
    public function build()
    {
        return $this->view('email.task-deadline-extended')
            ->with([
                'task' => $this->task,
                'oldDeadline' => $this->oldDeadline,
                'newDeadline' => $this->newDeadline,
            ]);
    }
}
