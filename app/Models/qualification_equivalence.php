<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class qualification_equivalence extends Model
{
    protected $fillable = [
        'created_by',
        'application_id',
        'update_by_admin',
        'academic_level',
        'equivalence_certificate'
    ];

    public function StudentName()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
}
