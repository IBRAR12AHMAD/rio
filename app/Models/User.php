<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
// use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Passport\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
    */
    protected $fillable = [
        'id',
        'employee_id',
        'employee_old_id',
        'sap_id',
        'profile_user',
        'name',
        'password',
        'strategic_unit',
        'designation',
        'email',
        'functionally_reports_to',
        'functional_head_name',
        'administratively_reports_to',
        'admin_head_name',
        'Gender',
        'phone_number',
        'role_id',
        'status',
        'su_head',
        'unique_id',
        'org_o',
        'profile_img',
        'university_id',
        'dep_id',
        'program_id',
        'address',
        'authenticated_id',
        'created_by',
        'StObjid',
        'student_category',
        'ExtStudentNo',
        'satellite_student',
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

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
    public function role(){
        return $this->belongsTo(Role::class,'role_id','id');
    }
    public function hasRole($roleName)
    {
        return $this->roles->where('guard_name', $roleName)->count() > 0;
    }
    public function user()
    {
        return $this->hasMany(user::class, 'su_head', 'name');
    }
    // public function profile() {
    //     return $this->hasOne(userprofile::class, 'employee_id', 'user_employee_id'); // Adjust the related model if needed
    // }

}