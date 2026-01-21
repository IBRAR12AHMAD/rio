<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TravelPlanning extends Model
{
    protected $fillable = [
        'created_by',
        'application_id',
        'update_by_admin',
        'expected_travel_date',
        'arriving_before_september',
        'flight_booking',
    ];

    public function StudentName()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }
}
