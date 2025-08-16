<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TaskCompleteNotification extends Notification
{
    use Queueable;

    public $task;
    public $completedBy;
    public $role;

    /**
     * Create a new notification instance.
     */
    public function __construct($task, $completedBy,$role)
    {
        $this->task = $task ;
        $this->completedBy = $completedBy;
        $this->role = $role;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];  // Only send via database
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'task_id' => $this->task->id,
            'task_title' => $this->task->title,
            'completed_by' => $this->completedBy,
            'role' => $this->role,
            'status' => 'completed',
            'message' => $this->completedBy . ' has completed the task "' . $this->task->title . '".'
        ];
    }
}
