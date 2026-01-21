<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class examdepartment extends Model
{
    protected $table = 'examdepartments';
    protected $fillable = [
        'document_label',
        'document_name',
        'created_by_label',
        'student_name',
        'applicationform_id',
    ];
}
