<?php
namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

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
        $tasksInProgress = Task::where('status', 'in-progress')->count(); // Tasks in progress
        $completedTasks = Task::where('status', 'completed')->count(); // Completed tasks

        // Optionally, fetch the most recent tasks (for admin to review)
        $recentTasks = Task::latest()->take(5)->get(); // Get the latest 5 tasks

        // Pass the data to the view
        return view('dashboard', [
            'totalTasks' => $totalTasks,
            'tasksInProgress' => $tasksInProgress,
            'completedTasks' => $completedTasks,
            'recentTasks' => $recentTasks
        ]);
    }
}

