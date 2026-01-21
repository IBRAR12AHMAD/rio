<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisaApplication extends Model
{
    protected $fillable = [
        'created_by',
        'application_id',
        'update_by_admin',
        'country',
        'method_of_application',
        'visa_file',
        'visa_interview',
        'visa_interview_file'
    ];

    public function UserVisaName()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
    public function countryRelation()
    {
        return $this->belongsTo(Country::class, 'country', 'id');
    }

}
