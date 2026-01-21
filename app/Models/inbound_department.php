<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class inbound_department extends Model
{
    public $table = 'inbound_departments';
    public $fillable = [
        'name',
        'department_code',
        'university_id',
        'status',
    ];

    public function InboundDepName()
    {
        return $this->belongsTo(inbound_university::class, 'university_id', 'id');
    }
}
