@extends('layouts.app')
<?php
$authUser = auth()->user(); 
$uid = $authUser->id; 
$uArr = array();
 foreach($users as $key => $val){
        $uArr[$val->id] = $val->name;
 }

?>
<nav class="flex items-center justify-end gap-4">

    <a
                            href="{{ url('/tasks') }}"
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
                    <h5 class="card-title">Task Title: {{ $task->title }}</h5>
 <form action="{{ route('show_task_to_user.store') }}" method="POST" class="mb-4">
            <span>
<div class="input-group">
   Show to user: 
    <select name="users" class="form-control custom-select">
     <option value=""></option>
      @foreach($uArr as $key => $val)
        <option value="{{ $key }}" >{{ $val }}</option>
      @endforeach
    </select>
</div>
</span>
</form>

<form action="{{ route('show_task_to_user.store') }}" method="POST" class="mb-4">
 <span>
    @foreach($uArr as $key => $val)
                <input type="checkbox" name ="users[]" value="{{ $key }}"
                       onchange="event.preventDefault(); document.getElementById('show_task_to_user.store{{ $task->id }}').submit();">
                {{ $val }}  
        @endforeach

            </span>
</form>
             </div>
            </div>
        </div>
    </div>
     </div>
@endsection