<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class inboundprogram extends Model
{
    public $table = 'inboundprograms';
    public $fillable =[
        'name',
        'program_code',
        'university_id',
        'department_id',
        'program_criteria',
        'define_eligibility_criteria',
        'status',
    ];

    public function deptName()
    {
        return $this->belongsTo(inbound_department::class, 'department_id', 'id');
    }
}
