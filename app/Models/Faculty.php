<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faculty extends Model
{
    protected $fillable = [
        'faculty_name',
        'dept_id',
        'status',
    ];

    public function department()
    {
        return $this->belongsTo(department::class, 'dept_id', 'id');
    }

}
