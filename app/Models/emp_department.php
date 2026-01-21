<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class emp_department extends Model
{
    protected $table = 'emp_departments';
    protected $fillable = [
        'dep_name',
        'latitude',
        'longitude',
        'distance',
        'created_by',
        'status',

    ];
}
