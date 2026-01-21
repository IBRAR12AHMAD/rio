<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentApplication extends Model
{
    protected $table = 'student_applications';
    protected $fillable = 
    [
        'university_id',
        'department_id',
        'program_id',
        'student_profile_id',
        'course_id',
        'created_by',
    ];
    /////////////////////////////////////  Outbound students data ////////////////////////////
    protected function university()
    {
        return $this->belongsTo(university::class, 'university_id', 'id');
    }
    protected function department()
    {
        return $this->belongsTo(department::class, 'department_id', 'id');
    }
    protected function program()
    {
        return $this->belongsTo(program::class, 'program_id', 'id');
    }
    /////////////////////////////////////  Inbound students data ////////////////////////////
    protected function Inbounduniversity()
    {
        return $this->belongsTo(inbound_university::class, 'university_id', 'id');
    }
    protected function inbound_department()
    {
        return $this->belongsTo(inbound_department::class, 'department_id', 'id');
    }
    protected function inboundprogram()
    {
        return $this->belongsTo(inboundprogram::class, 'program_id', 'id');
    }
}
