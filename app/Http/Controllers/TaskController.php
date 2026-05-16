<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use App\Models\ShowTask;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    //
    public function index()
{
    $tasks = Task::all(); // Get all tasks from the database
    $users = User::all(); // Get all users from the database
   // $showTasks = ShowTask::all(); // Get all show tasks from the database
   // Retrieve the currently authenticated user's ID...
    $id = Auth::id();
    $showTasks = ShowTask::where('user_id', $id)->pluck('task_id')->toArray();
    return view('tasks.index', compact('tasks'))->with(compact('users', 'showTasks')); // Pass tasks and users to the view
}
/*
public function create()
{
    return view('tasks.create'); // Show the form to create a new task

}
*/
public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
    ]);

    Task::create(['title' => $request->title, 'user_id' => $request->uid]);

    return redirect()->route('tasks.index');
}

public function update(Request $request, Task $task)
{
    $task->update(['is_completed' => $request->is_completed]);
    return redirect()->route('tasks.index');
}

public function destroy(Task $task)
{
    $task->delete();
    return redirect()->route('tasks.index');
}

public function show(Task $task)
    {
        $users = User::all();
        $showTasks = ShowTask::where('task_id', $task->id)->pluck('user_id');
        return view('tasks.show', compact('task', 'users', 'showTasks'));
    }

}