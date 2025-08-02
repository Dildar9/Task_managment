<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Deadline extends Model
{
    use HasFactory;

    // Defining the fillable attributes for mass-assignment
    protected $fillable = [
        'task_id', 
        'old_deadline', 
        'new_deadline', 
        'reason', 
        'status'
    ];

    // Relationship with the Task model
    public function task()
    {
        return $this->belongsTo(Task::class);
    }
}
