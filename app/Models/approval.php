<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class approval extends Model
{
    protected $table = 'approvals';
    protected $fillable = [
        'created_by',
        'user_name',
        'faculty_name',
        'order_number',
        'add_to_google_calendar',
        'status',
    ];
    public function user()
    {
        return $this->belongsTo(User::class, 'user_name', 'id');
    }
    public function faculty()
    {
        return $this->belongsTo(Faculty::class, 'faculty_name', 'id');
    }
    
}
