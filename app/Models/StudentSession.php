<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentSession extends Model
{
    protected $fillable = [
        'student_badge',
        'status',
        'created_by',
    ];
}
