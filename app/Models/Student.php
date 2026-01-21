<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $table = 'students';
    protected $fillable = [
        'StObjid',
        'StudentNo',
        'FirstName',
        'LastName',
        'FullName',
        'ScObjid',
        'ScStext',
        'OObjid',
        'OStext',
        'FObjid',
        'FStext',
        'OrgObjid',
        'OrgStext',
        'MidName',
        'Gender',
        'BirthDate',
        'Cnic',
        'Nationality',
        'StatusGroup',
        'StatusGroupType',
        'Partner',
        'Matrikel',
        'Address',
        'City',
        'Email',
        'ServiceNumber',
        'HoldType',
        'HoldReason',
        'CompanyCode',
        'RegistrationStatus',
        'AttendanceStatus',
        'AdmissionDate',
        'SearchEmail',
        'Country',
        'CGPA',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'StudentNo', 'StudentNo');
    }
}
