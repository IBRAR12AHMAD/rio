<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class program extends Model
{
    protected $table = 'programs';
    protected $fillable = [
        'prog_name',
        'dept_id',
        'prog_code',
        'status',
        'cgpa',
        'define_eligibility_criteria',
        'university_id'
    ];
    
    public function department()
    {
        return $this->belongsTo(department::class, 'dept_id', 'id');
    }

    public function university()
    {
        return $this->belongsTo(university::class, 'university_id', 'id');
    }
}
