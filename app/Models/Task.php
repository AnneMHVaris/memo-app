<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'is_completed', 'user_id'])]

class Task extends Model
{
    //
   // protected $fillable = ['title','is_completed'];
    protected $fillable = ['title', 'is_completed','user_id'];
}
