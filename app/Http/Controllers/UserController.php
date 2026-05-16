<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    //
     public function index()
{
    $users = User::all(); // Get all users from the database
    return view('users.index', compact('users')); // Pass users to the view
}

public function create()
{
    /*
$request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users',
        'password' => ['required', 'string', 'min:8', 'confirmed'],
    ]);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password), // Default password, should be changed by the user]);
        'role' => $request->role,
          ]);
*/
    return view('users.create'); // Show the form to create a new user

}

public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users',
        'password' => ['required', 'string', 'min:8', 'confirmed'],
    ]);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => $request->role,
    ]);

    return redirect()->route('users.index');
}

 public function edit(User $user)
    {

        return view('users.edit', compact('user'));
    }

public function update(Request $request, User $user)
{ 
    $password = $request->input('password');
    $old_password = $user->password;

     if( !Hash::check($password, $old_password)){
         $request->validate([
             'name' => 'required|string|max:255',
             'email' => 'required|email|unique:users,email,' . $user->id,
             'password' => ['nullable', 'string', 'min:8', 'confirmed'],
         ]);
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);
        $user->password = Hash::make($password);
        $user->update($request->only(['name', 'email', 'password', 'role']));
    } else {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);
            $user->update($request->only(['name', 'email', 'role']));
    }

   # $user->update($request->only(['name', 'email', 'password', 'role']));
    return redirect()->route('users.index');
}

public function destroy(User $user)
{
    $user->delete();
    return redirect()->route('users.index');
}

}

