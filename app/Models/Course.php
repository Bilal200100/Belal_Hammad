<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = [
        'subject_name',
        'subject_no',
        'teacher_name',
    ];
}
