<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisaInterviewPreparation extends Model
{
    protected $table = 'visa_interview_preparations';
    protected $fillable = [
        'created_by',
        'application_id',
        'update_by_admin',
        'checklist',
        'interview_optional_upload'
    ];

    public function UserNameShow()
   {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
}
