<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdmissionProcess extends Model
{
    protected $table = 'admission_processes';
    protected $fillable = [
        'created_by',
        'application_id',
        'update_by_admin',
        'fee_payment_proof',
        'academic_documents',
        'academic_document_names',
        'hod_approved',
        'approval_letter',
    ];

    public function StudentName()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
}
