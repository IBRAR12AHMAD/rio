<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class inbound_university extends Model
{
    public $table = 'inbound_universities';
    public $fillable =[
        'name',
        'campus',
        'status',
    ];
}
