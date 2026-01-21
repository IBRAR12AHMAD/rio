<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    protected $fillable = [
        'city_name',
        'state_id',
        'status'
    ];

    public function stateName()
    {
        return $this->belongsTo(State::class, 'state_id', 'id');
    }
}
