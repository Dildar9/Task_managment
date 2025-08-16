<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Task extends Model
{
    // Defining the fillable attributes for mass-assignment
    protected $fillable = [
        'title',
        'description',
        'deadline',
        'assigned_to',
        'status',
        'file_path',
        'created_by'
    ];

    // Defining the relationship between the Task and the User (assigned_to)
   
     public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
     public function extdeadline()
    {
        return $this->hasOne(Deadline::class);
    }

    public function revisions()
{
    return $this->hasMany(TaskRevision::class);
}
    public function users()
{
    return $this->belongsToMany(User::class, 'task_user');
}
    // Define the accessors or setters for formatted fields
    public function deadlineFormatted(): Attribute
    {
        return new Attribute(
            get: fn () => \Carbon\Carbon::parse($this->deadline)->format('F j, Y'), // Format date as "Month Day, Year"
        );
    }

    // Optional: Accessor for status display if needed (to display human-readable status)
    public function statusFormatted(): Attribute
    {
        return new Attribute(
            get: fn () => ucfirst(str_replace('-', ' ', $this->status)), // Converts 'in-progress' to 'In progress'
        );
    }

    // Add any other methods for the task's logic here
    // public static function getAllStatuses(): array
    // {
    //     return [
    //         self::STATUS_PENDING => 'Pending',
    //         self::STATUS_IN_PROGRESS => 'In Progress',
    //         self::STATUS_COMPLETED => 'Completed',
    //         self::STATUS_REVISED => 'Revision Needed',
    //     ];
    // }

    // Optional: If the task needs to send notifications or other actions, you can define additional methods
    public function assignToUser($userId)
    {
        $this->assigned_to = $userId;
        $this->save();
    }
}
