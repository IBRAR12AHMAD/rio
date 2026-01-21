<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinalTravel extends Model
{
    protected $fillable = [
        'created_by',
        'application_id',
        'update_by_admin',
        'finalChecklist',
    ];

    public function StudentName()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
}
