<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplicationForm extends Model
{
    protected $table = 'application_forms';
    protected $fillable = [
        'student_picture',
        'passport_number',
        'student_name',
        'father_name',
        'mother_name',
        'parent_cnic',
        'current_semester',
        'total_credit_hours',
        'latest_result',
        'nationality',
        'gender',
        'place_of_birth',
        'dob',
        'disability_status',
        'disability_description',
        'country',
        'state',
        'city',
        'address',
        'university_email',
        'alternative_email',
        'fixed_phone',
        'gsm_phone',
        'gurdian_phone_number',
        'cont_person_name',
        'relation_to_applicant',
        'home_phone',
        'mobile_phone',
        'allergies',
        'chronic_diseases',
        'medications_use',
        'vaccination_date',
        'visit_date',
        'spent_operations',
        'psychological_support',
        'hand_preference',
        'passport_receipt',
        'if_medical_conditions',
        'has_passport',
        'pas_isu_date',
        'pas_exp_date',
        'country_of_issuance',
        'province_issuance',
        'embassy_visa',
        'cv',
        'matric_mark_sheet',
        'matric_certificate',
        'intermediate_mark_sheet',
        'passport',
        'photocopy_visa',
        'intermediate_mark_certificate',
        'transcript',
        'attestation_description',
        'declaration',
        'bs_dmc',
        'bs_certificate',
        'cnic_front',
        'cnic_back',
        'created_by',
        'program_applying_for',
        'previous_educational_qualification',
        'last_institution_attended',
        'country_of_last_lnstitution',
        'native_language',
        'other_languages_spoken',
        'english_proficiency_level',
        'language_proficiency_test',
        'language_test_score',
        'accommodation_in_pak',
        'degree_level',
        'desired_faculty',
        'preferred_campus',
        'declaration_student_name',
        'declaration_student_signature',
        'declaration_date',
        'accommodation_details',
	    'psychological_details',
        'language_proficiency_letter',
        'statement_of_purpose',
        'recommendation_letter',
        'financial_proof',
        'health_insurance_document',
        'visa_Travel_document'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_name', 'id');
    }
    public function faculty()
    {
        return $this->belongsTo(User::class, 'faculty_name', 'id');
    }
    public function approval_process()
    {
        return $this->hasMany(ApprovalProcess::class, 'application_id', 'id');
    }
    public function countryName()
    {
        return $this->belongsTo(Country::class, 'country');
    }
    public function stateName()
    {
        return $this->belongsTo(State::class, 'state');
    }
    public function cityName()
    {
        return $this->belongsTo(City::class, 'city');
    }
    public function nationName()
    {
        return $this->belongsTo(Country::class, 'nationality', 'id');
    }
    public function countryIssuance()
    {
        return $this->belongsTo(Country::class, 'country_of_issuance', 'id');
    }
    // public function countryIssuance()
    // {
    //     return $this->belongsTo(Country::class, 'country_of_issuance');
    // }
    public function ProgramName()
    {
        return $this->belongsTo(inboundprogram::class, 'program_applying_for', 'id');
    }
    public function nationalName()
    {
        return $this->belongsTo(Country::class, 'nationality', 'id');
    }
    public function CampusName()
    {
        return $this->belongsTo(campus::class, 'preferred_campus', 'id');
    }
    public function createdByUser()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }


}
