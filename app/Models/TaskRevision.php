<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaskRevision extends Model
{
    use HasFactory;

    protected $fillable = [
        'task_id',
        'type',
        'details',
        'revision_file',
    ];

    // Relationship with Task model
    public function task()
    {
        return $this->belongsTo(Task::class);
    }
}
