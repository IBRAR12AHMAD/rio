<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisaStatusTracking extends Model
{
    protected $fillable = [
    'created_by',
    'application_id',
    'country_id',
    'update_by_admin',
    'visa_submission_date',
    'visa_tracking_number',
    'expected_travel_date',
    'visa_received',
    'visa_received_file',
    ];

    public function StudentName()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
    public function CountryName()
    {
        return $this->belongsTo(Country::class, 'country_id', 'id');
    }
}
