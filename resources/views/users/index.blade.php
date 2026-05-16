@extends('layouts.app')
<nav class="flex items-center justify-end gap-4">
  <a
                            href="{{ url('/home') }}"
                            class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal"
                        >
                            Dashboard
                        </a>
     <a
                            href="{{ url('/users/create') }}"
                            class="inline-block px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal"
                        >
                            Add an user
                        </a>
                        </nav>
 @section('content')         
<h1 class="text-center">Users List</h1>
<div class="container">
<div class="col-md-8">
<div class="card">
<div class="card-header">{{ __('Users List') }}</div>

<div class="card-body">
    
<table class="table">
        <th>Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Edit</th>
        <th>Delete</th>
    </tr>
@foreach($users as $user)
    <tr>
        <td>{{ $user->name }}</td>
        <td>{{ $user->email }}</td>
        <td>{{ $user->role }}</td>
        <td><a href="{{ url('/users/' . $user->id . '/edit') }}" class="btn btn-sm btn-primary">Edit</a></td>
        <td>
            <form action="{{ url('/users/' . $user->id) }}" method="POST" style="display: inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this user?')">Delete</button>
            </form>
        </td>
    </tr>
@endforeach
</table>
@endsection

</div>
</div>
</div>
</div>
