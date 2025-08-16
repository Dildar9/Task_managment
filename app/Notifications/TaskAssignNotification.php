<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\DatabaseMessage;
use Illuminate\Notifications\Notification;

class TaskAssignNotification extends Notification
{
    use Queueable;

    public $task; // Assuming you want to pass the task details to the notification

    /**
     * Create a new notification instance.
     *
     * @param $task
     */
    public function __construct($task)
    {
        $this->task = $task;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param object $notifiable
     * @return array<int, string>
     */
    public function via($notifiable): array
    {
        return ['database']; // Use database channel for the notification
    }

    /**
     * Get the database representation of the notification.
     *
     * @param object $notifiable
     * @return array<string, mixed>
     */
    public function toDatabase($notifiable): array
    {
        return [
            'task_id' => $this->task->id,
            'task_title' => $this->task->title,
            'task_status' => $this->task->status,
            'assigned_to' => $this->task->assignedTo()->pluck('name')->toArray(), // If you want to notify about who is assigned
            'message' => 'A task has been assigned to you: ' . $this->task->title,
        ];
    }

    /**
     * Get the array representation of the notification.
     *
     * @param object $notifiable
     * @return array<string, mixed>
     */
    public function toArray($notifiable): array
    {
        return [
            'task_id' => $this->task->id,
            'task_title' => $this->task->title,
            'task_status' => $this->task->status,
            'assigned_to' => $this->task->assignedTo()->pluck('name')->toArray(), 
            'message' => 'A task has been assigned to you: ' . $this->task->title,
        ];
    }
}
