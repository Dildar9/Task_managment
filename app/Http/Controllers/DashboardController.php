<?php
namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display the dashboard with task statistics and other details.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        // Fetch task statistics
        $totalTasks = Task::count();  // Total tasks
     $tasksInProgress = Task::whereNotIn('status', ['new', 'complete'])->count();
        $completedTasks = Task::where('status', 'complete')->count(); // Completed tasks

        // Optionally, fetch the most recent tasks (for admin to review)
        $recentTasks = Task::latest()->take(5)->get(); // Get the latest 5 tasks
        
        // Fetch unread notifications for the current user
        $user = Auth::user();  // Get the authenticated user
       $notifications = Notification::where('notifiable_id', $user->id)
            // ->where('notifiable_type', User::class) // This ensures that notifications are related to a User model
            ->orderBy('created_at', 'desc')
            ->take(5) // Limit to the latest 5 notifications
            ->get();
        // dd($notifications);
          foreach ($notifications as $notification) {
            if (is_string($notification->data)) {
        $notification->data = json_decode($notification->data, true); // Decode the JSON data
    }  // Decode the JSON data
        }
        // Pass the data to the view
        return view('dashboard', [
            'totalTasks' => $totalTasks,
            'tasksInProgress' => $tasksInProgress,
            'completedTasks' => $completedTasks,
            'recentTasks' => $recentTasks,
            'notifications' => $notifications
        ]);
    }
}


