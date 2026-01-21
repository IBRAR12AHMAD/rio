<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmbassyNOC extends Model
{
    protected $fillable = [
        'created_by',
        'application_id',
        'update_by_admin',
        'embassy_noc',
        'embassy_visa_document',
        'embassy_visa_applied',
        'embassy_visa_document_required'
    ];

    public function StudentName()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
}
