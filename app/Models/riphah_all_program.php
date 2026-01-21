<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class riphah_all_program extends Model
{
    protected  $table = 'riphah_all_programs';
    protected $fillable =[
        'id',
        'program_name',
        'program_criteria'
    ];
}
