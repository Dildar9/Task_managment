<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class TaskAcceptNotification extends Notification
{
    use Queueable;

    public $task;
    public $user;

    /**
     * Create a new notification instance.
     */
    public function __construct($task, $user)
    {
        $this->task = $task;
        $this->user = $user;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  object $notifiable
     * @return array<int, string>
     */
    public function via($notifiable): array
    {
        return ['database']; // Notify via database
    }

    /**
     * Get the database representation of the notification.
     *
     * @param  object $notifiable
     * @return array<string, mixed>
     */
    public function toDatabase($notifiable): array
    {
        return [
            'task_id' => $this->task->id,
            'task_title' => $this->task->title,
            'task_status' => $this->task->status,
            'accepted_by' => $this->user->name, // The user who accepted the task
            'message' => "{$this->user->name} has accepted the task: {$this->task->title}",
        ];
    }

    /**
     * Get the array representation of the notification.
     *
     * @param  object $notifiable
     * @return array<string, mixed>
     */
    public function toArray($notifiable): array
    {
        return [
            'task_id' => $this->task->id,
            'task_title' => $this->task->title,
            'task_status' => $this->task->status,
            'accepted_by' => $this->user->name,
            'message' => "{$this->user->name} has accepted the task: {$this->task->title}",
        ];
    }
}
