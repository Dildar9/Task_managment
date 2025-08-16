<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TaskDeadlineExtensionRequestedNotification extends Notification
{
    use Queueable;

    public $task, $newDeadline, $reason;

    public function __construct($task, $newDeadline, $reason)
    {
        $this->task = $task;
        $this->newDeadline = $newDeadline;
        $this->reason = $reason;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'task_id' => $this->task->id,
            'new_deadline' => $this->newDeadline,
            'reason' => $this->reason,
            'status' => 'pending',
        ];
    }
}

