<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use App\Models\Deadline;
use App\Models\Notification;
use App\Models\TaskRevision;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use App\Mail\TaskCreatedMail;
use App\Mail\TaskAssignedMail;
use App\Mail\TaskUpdatedMail;
use App\Mail\TaskRevisedMail;
use App\Mail\TaskDeadlineExtendedMail;
use App\Mail\TaskCompletedMail;
use App\Mail\TaskAcceptedMail;
use App\Mail\DeadlineExtensionRequestedMail;
use App\Notifications\TaskCreatedNotification;
use Illuminate\Support\Facades\Mail;
use App\Notifications\TaskUpdatedNotification;
use App\Notifications\TaskdeleteNotification;
use App\Notifications\TaskAssignNotification;
use App\Notifications\TaskAcceptNotification;
use App\Notifications\TaskCompleteNotification;
use App\Notifications\TaskDeadlineApprovedNotification;
use App\Notifications\TaskDeadlineExtensionRequestedNotification;
use App\Notifications\TaskRevisedNotification;
use Illuminate\Support\Facades\Storage;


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
  
    $tasks = Task::with(['assignedTo', 'extdeadline', 'revisions'])->get();

 
    $users = User::whereIn('type', ['POC', 'Developer', 'SQA'])->get();


    $deadlines = Deadline::all();

    return view('tasks.index', compact('tasks', 'users', 'deadlines'));
}


 
    public function create()
    {
        $users = User::whereIn('type', ['POC', 'Developer', 'SQA'])->get();
        return view('tasks.create', compact('users'));
    }



public function store(Request $request)
{
    $validator = Validator::make($request->all(), [
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'deadline' => 'nullable|date', 
        'assigned_to' => 'nullable|array', 
        'assigned_to.*' => '', 
        'file'=>'nullable'
    ]);

    // Check if validation fails
    if ($validator->fails()) {
        return redirect()->route('tasks.index')
            ->withErrors($validator)
            ->withInput();
    }
    $status = 'new'; 
    if ($request->assigned_to && $request->assigned_to[0] != 'assign_later') {
        $status = 'developing'; 
    }
    $task = Task::create([
        'title' => $request->title,
        'description' => $request->description,
        'deadline' => $request->deadline,  
        'status' => $status,
        'created_by'=> Auth::user()->name
    ]);

    if ($request->hasFile('file')) {

    $path = $request->file('file')->store('tasks', 'public');
    $task->file_path = $path;  
    $task->save();
}
    
    // dd($request->all());
    if ($request->assigned_to && $request->assigned_to[0] != 'assign_later') {
        $task->users()->attach($request->assigned_to);
    }
      $users = User::whereIn('type', ['POC', 'Developer', 'SQA'])->where('id', '!=', Auth::user()->id)->get();
      foreach ($users as $user) {
        $user->notify(new TaskCreatedNotification($task));
    }
    foreach ($users as $user) {
        Mail::to($user->email)->send(new TaskCreatedMail($task));
    }
     


    return redirect()->route('tasks.index')->with('success', 'Task created successfully!');
}
    public function edit($id)
    {
      
        $task = Task::findOrFail($id);
        $users = User::all(); 
       
        return view('tasks.edit', compact('task', 'users'));
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
             'deadline' => 'required|date|after:' . now(), 
            'assigned_to' => 'nullable|', 
        ]);
        $task = Task::findOrFail($id);
        $task->update([
            'title' => $request->title,
            'description' => $request->description,
            'deadline' => $request->deadline,
            'assigned_to' => $request->assigned_to,
        ]);
    $users = User::whereIn('type', ['POC', 'Developer', 'SQA'])
                 ->where('id', '!=', Auth::user()->id)
                 ->get();
foreach ($users as $user) {
        $user->notify(new TaskUpdatedNotification($task)); 
    }
    foreach ($users as $user) {
        Mail::to($user->email)->send(new TaskUpdatedMail($task));
    }

    
        return redirect()->route('tasks.index')->with('success', 'Task updated successfully!');
    }
    public function destroy($id)
    {
        $task = Task::findOrFail($id);
        $task->delete(); 
      $users = User::whereIn('type', ['POC', 'Developer', 'SQA'])
                 ->where('id', '!=', Auth::user()->id)
                 ->get();
foreach ($users as $user) {
        $user->notify(new TaskdeleteNotification($task));  
    }
        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully!');
    }
   public function assign(Request $request, $id)
{
    $request->validate([
        'assigned_to' => 'nullable|array', 
        'assigned_to.*' => '', 
    ]);

   
    $task = Task::findOrFail($id);
    $task->status = 'developing'; 
    $task->save();


    if ($request->assigned_to) {
        $task->users()->sync($request->assigned_to);  
    }
      $assignedUsers = User::whereIn('id', $request->assigned_to)->get();

   
      $users = User::whereIn('type', ['POC', 'Developer', 'SQA'])->where('id', '!=', Auth::user()->id)->get();
      
foreach ($users as $user) {
        $user->notify(new TaskAssignNotification($task)); 
    }
    foreach ($users as $user) {
        Mail::to($user->email)->send(new TaskAssignedMail($task,$assignedUsers));
    }

    return redirect()->route('tasks.index')->with('success', 'Task assigned successfully!');
}


    // Unassign task (for Admin)
  public function unassign(Request $request, $id)
{
    $task = Task::findOrFail($id);

    if ($request->has('assigned_to') && $request->assigned_to[0] == 'unassign_all') {
     
        $task->users()->detach();  
    } else {
        $task->users()->detach($request->assigned_to);
    }

    $task->status = 'new';
    $task->save();

    return redirect()->route('tasks.index')->with('success', 'Task unassigned successfully!');
}



    // Accept Task (Developer)
   public function accept($id)
{
    // Find the task by ID
    $task = Task::findOrFail($id);
    if ($task->status == 'new') {
                  $task->status = 'developing';
            if (Auth::user()->type == 'SQA') {
                  $task->status = 'sqa_testing';
               }
        $task->save();
        $task->users()->syncWithoutDetaching([Auth::user()->id]);

         $users = User::whereIn('type', ['POC', 'Developer', 'SQA'])
                     ->where('id', '!=', Auth::user()->id)
                     ->get();
        
foreach ($users as $user) {
    $user->notify(new TaskAcceptNotification($task, $user)); 
}
        foreach ($users as $user) {
            Mail::to($user->email)->send(new TaskAcceptedMail($task, Auth::user(), 'Developer'));  // Specify the role
        }
    }
    return redirect()->route('tasks.index')->with('success', 'Task accepted successfully!');
}

  public function complete($id)
{
    $task = Task::findOrFail($id);
    if (Auth::user()->type == 'Developer' && $task->status == 'developing') {
        $task->status = 'sqa_testing';
        $task->save();

      
        $users = User::whereIn('type', ['POC', 'Developer', 'SQA'])->where('id', '!=', Auth::user()->id)->get();
        //  foreach ($users as $user) {
        //     $user->notify(new TaskCompleteNotification($task, Auth::user()->name, 'Developer'));
        // }
        foreach ($users as $user) {
    $user->notify(new TaskCompleteNotification($task, Auth::user()->name, 'Developer'));
}

        foreach ($users as $user) {
            Mail::to($user->email)->send(new TaskCompletedMail($task, Auth::user(), 'Developer'));
        }
    }

    if (Auth::user()->type == 'SQA' && $task->status == 'sqa_testing') {
        $task->status = 'finalized';
        $task->save();
        $users = User::whereIn('type', ['POC', 'Developer', 'SQA'])->where('id', '!=', Auth::user()->id)->get();
        foreach ($users as $user) {
            $user->notify(new TaskCompleteNotification($task, Auth::user()->name, 'SQA'));
        }
        
        foreach ($users as $user) {
            Mail::to($user->email)->send(new TaskCompletedMail($task, Auth::user(), 'SQA'));
        }
    }

    if (Auth::user()->type == 'POC' && $task->status == 'finalized') {
        $task->status = 'complete';
        $task->save();
        $users = User::whereIn('type', ['POC', 'Developer', 'SQA'])->where('id', '!=', Auth::user()->id)->get();
         foreach ($users as $user) {
            $user->notify(new TaskCompleteNotification($task, Auth::user()->name, 'POC'));
        }
        foreach ($users as $user) {
            Mail::to($user->email)->send(new TaskCompletedMail($task, Auth::user(), 'POC'));
        }
    }

    return redirect()->route('tasks.index')->with('success', 'Task completed successfully!');
}

public function requestDeadlineExtension(Request $request, $id)
{
    $request->validate([
        'new_deadline' => 'required|date|after:' . now(),  
        'reason' => 'required|string',
    ]);
    $task = Task::findOrFail($id);

    $deadline = Deadline::where('task_id', $task->id)->first();

    if ($deadline) {
        $deadline->update([
            'old_deadline' => $task->deadline, 
            'new_deadline' => $request->new_deadline, 
            'reason' => $request->reason,
            'status' => 'pending',  
        ]);
    } else {
       
        Deadline::create([
            'task_id' => $task->id,
            'old_deadline' => $task->deadline, 
            'new_deadline' => $request->new_deadline, 
            'reason' => $request->reason,
            'status' => 'pending',
        ]);
    }
    $users = User::whereIn('type', ['POC', 'Developer', 'SQA'])
        ->where('id', '!=', Auth::user()->id)
        ->get();
            foreach ($users as $user) {
        $user->notify(new TaskDeadlineExtensionRequestedNotification($task, $request->new_deadline, $request->reason));
    }


    foreach ($users as $user) {
        Mail::to($user->email)->send(new DeadlineExtensionRequestedMail($task, $request->new_deadline, $request->reason));
    }

    return redirect()->route('tasks.index')->with('success', 'Deadline extension requested successfully!');
}

   public function approveDeadlineExtension($id)
{
    $task = Task::findOrFail($id);
    $deadline = $task->extdeadline;  
    if ($deadline ) {
        $task->deadline = $deadline->new_deadline;
        $task->save();
        $deadline->status = 'approved';
        $deadline->save();

        $oldDeadline = $deadline->old_deadline ? \Carbon\Carbon::parse($deadline->old_deadline)->format('F j, Y, g:i A') : null;
        $newDeadline = \Carbon\Carbon::parse($deadline->new_deadline)->format('F j, Y, g:i A');

        $users = User::whereIn('type', ['POC', 'Developer', 'SQA'])
            ->where('id', '!=', Auth::user()->id)
            ->get();

        foreach ($users as $user) {
             foreach ($users as $user) {
            $user->notify(new TaskDeadlineApprovedNotification($task, $oldDeadline, $newDeadline));
        }
            Mail::to($user->email)->send(new TaskDeadlineExtendedMail($task, $oldDeadline, $newDeadline));
        }
    } else {
        return redirect()->route('tasks.index')->with('error', 'Invalid deadline or task.');
    }
    
    
    return redirect()->route('tasks.index')->with('success', 'Deadline extension approved successfully!');
}

    public function disapproveDeadlineExtension($id)
    {
        $task = Task::findOrFail($id);
        $task->new_deadline = null;
        $task->save();
        
        return redirect()->route('tasks.index')->with('success', 'Deadline extension disapproved.');
    }

   public function downloadFile($taskId, $revisionId = null)
    $task = Task::findOrFail($taskId);

    if ($revisionId) {
        $revision = TaskRevision::findOrFail($revisionId);

        if ($revision->revision_file && Storage::disk('public')->exists($revision->revision_file)) {
            return response()->download(storage_path('app/public/' . $revision->revision_file));
        } else {
            return redirect()->route('tasks.index')->with('error', 'Revision file not found.');
        }
    }
    if ($task->file_path && Storage::disk('public')->exists($task->file_path)) {
        return response()->download(storage_path('app/public/' . $task->file_path));
    }

    return redirect()->route('tasks.index')->with('error', 'File not found.');
}


public function revise(Request $request, $id)
{
    $request->validate([
        'type' => 'required|in:SQA,POC',
        'details' => 'required|string',
        'revision_file' => 'nullable|file|mimes:pdf,docx,xlsx,jpg,jpeg,png',
    ]);
    $task = Task::findOrFail($id);
   $revisionFilePath = null;

    if ($request->hasFile('revision_file')) {
        $revisionFilePath = $request->file('revision_file')->store('revisions', 'public');
    }

    $taskrev = TaskRevision::create([
        'task_id' => $task->id,
        'type' => $request->type,
        'details' => $request->details,
        'revision_file' => $revisionFilePath, 
    ]);
     $assignedUsers = $task->users; 

//   ? $userTypes = $assignedUsers->pluck('type')->unique(); // Get unique types of assigned users
// dd($userTypes);
    // If all assigned users are of type SQA, change the task status to 'sqa_testing'
    // if ( $userTypes->contains('SQA')) {
    //     $task->status = 'sqa_testing';
    // } else {
        // If there are mixed types (SQA and Developer), set status to 'developing'
        $task->status = 'developing';
    // }
   $users = User::whereIn('type', ['POC', 'Developer', 'SQA'])->where('id', '!=', Auth::user()->id)->get();

  foreach ($users as $user) {
        $user->notify(new TaskRevisedNotification($task));
    }
    foreach ($users as $user) {
        Mail::to($user->email)->send(new TaskRevisedMail($task,$taskrev));
    }
    return redirect()->route('tasks.index')->with('success', 'Task revision submitted successfully!');
} 


public function markAsRead($id)
{
    $notification = Notification::where('notifiable_id', auth()->user->id)
            ->where('id', $id);
    $notification->markAsRead();

    return response()->json(['message' => 'Notification marked as read.']);
}


}
