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
    $showTasksArr[] = $showTask;
 }

?>
<nav class="flex items-center justify-end gap-4">

    <a
                            href="{{ url('/task') }}"
                            class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal"
                        >
                            Tasks
                        </a>
                    </nav>

@section('content')
<h1 class="text-center">Show task to user</h1>
<div class="container">
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">{{ $task->title }}</h5>
<form action="{{ route('show_task.store') }}" method="POST" class="mb-4">
 <table>
    @foreach($uArr as $key => $val)
    <tr>
        <?php
        if(in_array($key, $showTasksArr)) {
            ?> 
            <td><input type="checkbox" name ="users[]" value="{{ $key }}" checked
                       onchange="event.preventDefault(); document.getElementById('show_task.store{{ $task->id }}').submit();">
                {{ $val }}
                
<?php
        } else {
            ?>
            <td><input type="checkbox" name ="users[]" value="{{ $key }}"
                       onchange="event.preventDefault(); document.getElementById('show_task.store{{ $task->id }}').submit();">
                {{ $val }}
                <?php
        }
        ?>
</td></tr>

        @endforeach
<input type="hidden" name="task_id" value="{{ $task->id }}">
<tr>
        <td>
 <button type="submit" class="btn btn-primary">
                                    {{ __('Update') }}
                                </button>
                                </td></tr>
            </table>

</form>

             </div>
            </div>
        </div>
    </div>
     </div>
@endsection