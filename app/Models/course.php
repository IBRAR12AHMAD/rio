<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class course extends Model
{
    protected $table = 'courses';
    protected $fillable = [
        'course_name',
        'course_code',
        'program_id',
        'department_id',
        'status',
    ];

    public function programName()
    {
        return $this->belongsTo(program::class, 'program_id', 'id');
    }
    public function departmentName()
    {
        return $this->belongsTo(department::class, 'department_id', 'id');
    }
}
