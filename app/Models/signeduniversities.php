<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class signeduniversities extends Model
{
    protected $table = 'signeduniversities';
    protected $fillable = [
        'university_name',
        'university_logo',
        'status',
        'created_by'
    ];
}
