<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

#[Fillable(['task_id', 'user_id'])]

class ShowTask extends Model
{
    //
   // protected $fillable = ['title','is_completed'];
    protected $fillable = ['task_id', 'user_id'];
}

?>

