<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use App\Models\Deadline;
use App\Models\TaskRevision;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class TaskController extends Controller
{
    // Admin-only middleware for task operations
    // public function __construct()
    // {
    //     // Only authenticated users can perform task operations
    //     $this->middleware('auth');
    // }

    // Display a listing of tasks
    public function index()
{
    // Get all tasks with their associated user (assigned_to) and deadlines
    $tasks = Task::with(['assignedTo', 'extdeadline'])->get();

    // Get all users (for assigning and unassigning tasks)
    $users = User::all();

    // Get all deadline extensions (if any)
    $deadlines = Deadline::all();
    // dd( $deadlines,  $users,$tasks);

    return view('tasks.index', compact('tasks', 'users', 'deadlines'));
}


    // Show the form to create a new task
    public function create()
    {
        $users = User::all(); // Fetch all users for assignment
        return view('tasks.create', compact('users'));
    }

    // Store a newly created task
   // In TaskController

public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'deadline' => 'required|date|',  // Ensure both date and time are provided
          'assigned_to' => 'nullable|array', // Ensure assigned_to is an array
           'assigned_to.*' => '',  // Make assigned_to optional
    ]);

    // Check if validation fails
    if ($validator->fails()) {
        // Return back to the previous page with validation errors
        return redirect()->route('tasks.index')
            ->withErrors($validator)
            ->withInput();  // Optionally, keep the form data
    }
    // Set task status based on whether a user is assigned
    $status = $request->assigned_to ? 'developing' : 'new';

    // Create the task with both date and time for deadline
    $task=Task::create([
        'title' => $request->title,
        'description' => $request->description,
        'deadline' => $request->deadline,  // Store the full datetime (date + time)
        'status' => $status, // Set default status to "new" or "developing"
    ]);
     if ($request->assigned_to) {
        $task->users()->attach($request->assigned_to);
    }

    return redirect()->route('tasks.index')->with('success', 'Task created successfully!');
}


    // Show the form to edit a task
    public function edit($id)
    {
      
        $task = Task::findOrFail($id);
        $users = User::all(); // List all users for re-assignment
       
        return view('tasks.edit', compact('task', 'users'));
    }

    // Update the specified task
    public function update(Request $request, $id)
    {
        // Validate the incoming request
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'deadline' => 'required|date',
            'assigned_to' => 'nullable|', // Make assigned_to optional
        ]);

        // Find the task by ID and update its attributes
        $task = Task::findOrFail($id);
        $task->update([
            'title' => $request->title,
            'description' => $request->description,
            'deadline' => $request->deadline,
            'assigned_to' => $request->assigned_to,
        ]);

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully!');
    }

    // Delete the specified task
    public function destroy($id)
    {
        $task = Task::findOrFail($id);
        $task->delete(); // Delete the task from the database

        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully!');
    }

    // Assign task to a user (for Admin)
    public function assign(Request $request, $id)
    {
        $request->validate([
              'assigned_to' => 'required|array', // Ensure assigned_to is an array
        'assigned_to.*' => '',  // Ensure the user exists
        ]);

        // Find the task and assign it to a user
        $task = Task::findOrFail($id);
        $task->status = 'developing'; // Set status to developing when assigned
        $task->save();
   $task->users()->sync($request->assigned_to); 
        // Redirect back with success message
        return redirect()->route('tasks.index')->with('success', 'Task assigned successfully!');
    }

    // Unassign task (for Admin)
    public function unassign(Request $request, $id)
    {
        $request->validate([
            'assigned_to' => 'required', // Ensure the user exists
        ]);

        // Find the task and unassign it
        $task = Task::findOrFail($id);
        $task->assigned_to = null;  // Set assigned_to to null
        $task->status = 'new';      // Set status to 'new' after unassigning
        $task->save();

        return redirect()->route('tasks.index')->with('success', 'Task unassigned successfully!');
    }

    // Accept Task (Developer)
    public function accept($id)
    {
        // Find the task by ID
        $task = Task::findOrFail($id);

        // If the task is assigned to the authenticated user, change the status to 'developing'
        if ( $task->status == 'new') {
            $task->assigned_to = Auth::user()->id;
            $task->status = 'developing';
            $task->save();
        }

        return redirect()->route('tasks.index')->with('success', 'Task accepted successfully!');
    }

    // Complete Task (Developer/SQA)
    public function complete($id)
    {
        // Find the task by ID
        $task = Task::findOrFail($id);

        // If the user is a developer and the task is 'developing', change status to 'sqa_testing'
        if (Auth::user()->type == 'developer' && $task->status == 'developing') {
            $task->status = 'sqa_testing';
            $task->save();
        }

        // If the user is SQA and the task is 'sqa_testing', change status to 'finalized'
        if (Auth::user()->type == 'SQA' && $task->status == 'sqa_testing') {
            $task->status = 'finalized';
            $task->save();
        }

        return redirect()->route('tasks.index')->with('success', 'Task completed successfully!');
    }

    // Request Deadline Extension (POC)
  // In TaskController

public function requestDeadlineExtension(Request $request, $id)
{
    // Validate the incoming request
    $request->validate([
        'new_deadline' => 'required|date',  // Ensure new_deadline includes both date and time
        'reason' => 'required|string',
    ]);

    // Find the task by ID
    $task = Task::findOrFail($id);

    // Check if a deadline record already exists for this task
    $deadline = Deadline::where('task_id', $task->id)->first();

    if ($deadline) {
        // If the deadline exists, update it with both the old and new deadlines (including time)
        $deadline->update([
            'old_deadline' => $task->deadline,  // Store the current deadline as the old deadline
            'new_deadline' => $request->new_deadline, // Store the new deadline (with date and time)
            'reason' => $request->reason,
            'status' => 'pending',  // Set to pending (or other statuses as needed)
        ]);
    } else {
        // If no deadline record exists, create a new one
        Deadline::create([
            'task_id' => $task->id,
            'old_deadline' => $task->deadline, // Store the current deadline as the old deadline
            'new_deadline' => $request->new_deadline, // Store the new deadline (with date and time)
            'reason' => $request->reason,
            'status' => 'pending', // Set to pending (or other statuses as needed)
        ]);
    }

    return redirect()->route('tasks.index')->with('success', 'Deadline extension requested successfully!');
}


    // Approve Deadline Extension (POC)
    public function approveDeadlineExtension($id)
    {
        // Find the task by ID
        $task = Task::findOrFail($id);

        // Set the deadline to the new deadline value if it's approved
        if ($task->new_deadline) {
            $task->deadline = $task->new_deadline;
            $task->save();
        }

        return redirect()->route('tasks.index')->with('success', 'Deadline extension approved successfully!');
    }

    // Disapprove Deadline Extension (POC)
    public function disapproveDeadlineExtension($id)
    {
        // Find the task by ID
        $task = Task::findOrFail($id);

        // Clear the new deadline if disapproved
        $task->new_deadline = null;
        $task->save();

        return redirect()->route('tasks.index')->with('success', 'Deadline extension disapproved.');
    }

    public function downloadFile($taskId)
{
    // Find the task by ID
    $task = Task::findOrFail($taskId);

    // Check if the file exists and if the task has a revision file
    if ($task->revision_file && Storage::exists($task->revision_file)) {
        // Return the file for download
        return response()->download(storage_path('app/' . $task->revision_file));
    }

    // If the file doesn't exist, redirect with an error message
    return redirect()->route('tasks.index')->with('error', 'File not found.');
}
    

public function revise(Request $request, $id)
{
    // Validate the incoming request
    $request->validate([
        'type' => 'required|in:SQA,POC',
        'details' => 'required|string',
        'revision_file' => 'nullable|file|mimes:pdf,docx,xlsx,jpg,jpeg,png', // Allow specific file types
    ]);

    // Find the task by ID
    $task = Task::findOrFail($id);

    // Handle file upload if exists
    $revisionFilePath = null;
    if ($request->hasFile('revision_file')) {
        // Store the file and get its path
        $revisionFilePath = $request->file('revision_file')->store('revisions', 'public');
    }

    // Create the task revision record
    TaskRevision::create([
        'task_id' => $task->id,
        'type' => $request->type,
        'details' => $request->details,
        'revision_file' => $revisionFilePath, // Store file path if it exists
    ]);

    return redirect()->route('tasks.index')->with('success', 'Task revision submitted successfully!');
} 

}
