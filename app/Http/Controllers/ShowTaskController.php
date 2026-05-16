<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use App\Models\ShowTask;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;

class ShowTaskController extends Controller
{
    //
    public function index(Task $task)
{
    // $tasks = Task::all(); // Get all tasks from the database
    $users = User::all(); // Get all users from the database
    // Retrieve the currently authenticated user's ID...
    $id = Auth::id();
    $showTasks = ShowTask::where('user_id', $id)->pluck('task_id')->toArray();

    return view('show_task.index', compact('task'))->with(compact('users', 'showTasks')); // Pass tasks and users to the view
}

public function store(Request $request)
{
    $users = $request->users;
    $taskId = $request->task_id;
    $showTasks = ShowTask::where('task_id', $taskId)->pluck('user_id')->toArray();
    // $showTasks = ShowTask::where('task_id', $taskId, 'user_id', $id)->pluck('user_id')->toArray();
    foreach ($users as $user_id) {
        if(! in_array($user_id, $showTasks)) {
            ShowTask::create(['task_id' => $request->task_id, 'user_id' => $user_id]);
        }
    }

    return redirect()->route('tasks.index');
}

}

