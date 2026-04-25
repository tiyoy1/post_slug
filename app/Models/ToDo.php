<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['task', 'description', 'is_completed'])]
class ToDo extends Model
{
    //
}
