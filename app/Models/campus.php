<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class campus extends Model
{
    protected $table = 'campuses';
    protected $fillable = [
        'name',
        'city',
        'campus_code',
        'status',
    ];

    public function state()
    {
        return $this->belongsTo(State::class);
    }
    public function cityName()
    {
        return $this->belongsTo(city::class, 'city', 'id');
    }

}
