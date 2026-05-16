@extends('layouts.app')
<?php
$authUser = auth()->user(); 
$uid = $authUser->id; 
$uArr = array();

 foreach($users as $key => $val){
        $uArr[$val->id] = $val->name;
 }

 $showTasksArr = array();
 foreach($showTasks as $showTask) {
   // $showTasksArr[$showTask->user_id] = $showTask->user_id;
     $showTasksArr[$showTask] = $showTask;
 }

?>
<nav class="flex items-center justify-end gap-4">
     <a
                            href="{{ url('/home') }}"
                            class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal"
                        >
                            Dashboard
                        </a>
                    </nav>
@section('content')
<h1 class="text-center">To-Do List</h1>
<div class="container">
<div class="col-md-8">
<div class="card">
<div class="card-header">{{ __('To-Do List') }}</div>

<div class="card-body">
<form action="{{ route('tasks.store') }}" method="POST" class="mb-4">
    @csrf
    <div class="input-group">
        <input type="text" name="title" class="form-control" placeholder="Add a new task">
        <input type="hidden" name="uid" value="{{ $uid }}">
        <button type="submit" class="btn btn-primary">Add Task</button>
    </div>
</form>

<ul class="list-group">
    @foreach ($tasks as $task)
        
            <?php
            if( $task->user_id == $uid) { 
           
                ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
            <span>
                <input type="checkbox" {{ $task->is_completed ? 'checked' : '' }}
                       onchange="event.preventDefault(); document.getElementById('update-task-{{ $task->id }}').submit();">
                {{ $task->title }}  
            </span>
            <form id="update-task-{{ $task->id }}" action="{{ route('tasks.update', $task) }}" method="POST" style="display: none;">
                @csrf
                @method('PUT')
                <input type="hidden" name="is_completed" value="{{ $task->is_completed ? 0 : 1 }}">
            </form>

<a href="{{ url('/tasks/' . $task->id . '/show') }}">
  	<button class="btn btn-sm btn-primary">Show task  {{ $task->title }} to users</button>
</a>

            <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="margin-left: 10px;">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm">Delete</button>
            </form>
 </li>
            <?php }
elseif(in_array($task->id, $showTasksArr)) { 
    ?>
     <li class="list-group-item d-flex justify-content-between align-items-center">
  <span>
                <input type="checkbox" {{ $task->is_completed ? 'checked' : '' }}
                       onchange="event.preventDefault(); document.getElementById('update-task-{{ $task->id }}').submit();">
                {{ $task->title }}  
            </span>
            
            </li>
<?php
}
           
           ?>
               
        @endforeach
</ul>
@endsection
</div>
</div>
</div>
</div>

