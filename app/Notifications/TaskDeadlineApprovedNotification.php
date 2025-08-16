<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TaskDeadlineApprovedNotification extends Notification
{
    use Queueable;

    public $task, $oldDeadline, $newDeadline;

    public function __construct($task, $oldDeadline, $newDeadline)
    {
        $this->task = $task;
        $this->oldDeadline = $oldDeadline;
        $this->newDeadline = $newDeadline;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'task_id' => $this->task->id,
            'old_deadline' => $this->oldDeadline,
            'new_deadline' => $this->newDeadline,
            'status' => 'approved',
        ];
    }
}
